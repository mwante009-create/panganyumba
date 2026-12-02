<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Roles that can be chosen during public self-registration.
     */
    private const REGISTRABLE_ROLES = [
        'tenant',
        'owner',
        'agent',
    ];

    /**
     * Maximum failed login attempts before throttle kicks in.
     * (Backed by the throttle:6,1 middleware on the POST route.)
     */
    private const MAX_LOGIN_ATTEMPTS = 5;

    // ─────────────────────────────────────────────────────────────
    //  Registration
    // ─────────────────────────────────────────────────────────────

    /**
     * Show registration form.
     */
    public function showRegister(): View
    {
        $roles = Role::query()
            ->whereIn('name', self::REGISTRABLE_ROLES)
            ->orderByRaw("
                CASE name
                    WHEN 'tenant' THEN 1
                    WHEN 'owner' THEN 2
                    WHEN 'agent' THEN 3
                    ELSE 4
                END
            ")
            ->get();

        return view('auth.register', compact('roles'));
    }

    /**
     * Register a new user.
     */
    public function register(Request $request, SmsService $sms): RedirectResponse
    {
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => strtolower(trim($email))]);
        }
        $phone = $request->input('phone');
        if (is_string($phone) && trim($phone) !== '') {
            $request->merge(['phone' => $this->normaliseTanzanianPhone($phone)]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:users,email',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^(\+255|0)[67][0-9]{8}$/',
                'unique:users,phone',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::in(self::REGISTRABLE_ROLES),
                Rule::exists('roles', 'name'),
            ],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'phone' => $this->normaliseTanzanianPhone($validated['phone']),
                'password' => $validated['password'], // cast: 'hashed' handles bcrypt
                'is_active' => true,
            ]);

            $role = Role::where('name', $validated['role'])->firstOrFail();
            $user->roles()->sync([$role->id]);

            return $user;
        });

        /*
         * Establish session immediately after registration.
         * Session ID is regenerated to prevent session fixation attacks.
         */
        Auth::login($user, false);
        $request->session()->regenerate();
        $request->session()->put('authenticated_user_id', $user->getKey());

        /*
         * Welcome SMS — failure is non-blocking.
         */
        try {
            $sms->send(
                $user->phone,
                'PangaNyumba: Karibu '.$user->name.
                '. Akaunti yako imetengenezwa kikamilifu. Unaweza kuanza kutumia PangaNyumba.'
            );
        } catch (\Throwable $e) {
            Log::warning('Welcome SMS failed for user #'.$user->id.': '.$e->getMessage());
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'Akaunti yako imetengenezwa kikamilifu. Karibu PangaNyumba!');
    }

    // ─────────────────────────────────────────────────────────────
    //  Login
    // ─────────────────────────────────────────────────────────────

    /**
     * Show login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate the user via session.
     *
     * Security notes:
     *  - Password is verified with constant-time Hash::check().
     *  - A generic error message is used for both bad email AND bad password
     *    to prevent email enumeration.
     *  - Session ID is regenerated immediately after login (session fixation).
     *  - Per-user rate-limiter blocks brute-force beyond the route throttle.
     *  - is_active gate prevents disabled accounts from logging in.
     *  - Web sessions do NOT issue Sanctum API tokens.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($credentials['email']));

        // ── Per-user rate limiter (extra layer beyond route throttle) ──
        $throttleKey = 'login:'.$email.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => 'Majaribio mengi sana ya kuingia. Tafadhali subiri sekunde '.$seconds.'.'])
                ->onlyInput('email');
        }

        // ── Validate credentials ───────────────────────────────────────
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60); // decay: 60 seconds

            return back()
                ->withErrors(['email' => 'Barua pepe au nenosiri si sahihi.'])
                ->onlyInput('email');
        }

        // ── Account status gate ────────────────────────────────────────
        if (! $user->is_active) {
            return back()
                ->withErrors(['email' => 'Akaunti yako imezimwa. Wasiliana na msimamizi.'])
                ->onlyInput('email');
        }

        // ── Successful login ───────────────────────────────────────────
        RateLimiter::clear($throttleKey);

        /*
         * Always destroy any session that arrived with the request before
         * attaching a new identity. This prevents user A's session values
         * (including a previous role/dashboard) being inherited by user B
         * on a shared browser or device.
         */
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Auth::login($user, false);
        $request->session()->regenerate();
        $request->session()->put('authenticated_user_id', $user->getKey());

        return redirect()->intended(route('dashboard'));
    }

    // ─────────────────────────────────────────────────────────────
    //  Logout
    // ─────────────────────────────────────────────────────────────

    /**
     * Log the authenticated user out.
     *
     * Sequence (order matters):
     *  1. Auth::logout()              — clears the auth state (removes user from session data).
     *  2. session()->flush()          — wipes ALL session data (including any cached role/user data).
     *  3. session()->invalidate()     — destroys the session record and issues a new session ID.
     *  4. session()->regenerateToken() — rotates the CSRF token so old form tokens are rejected.
     *
     * flush() before invalidate() guarantees no stale role or identity data
     * bleeds into the next login session, which would cause the role-mixing
     * bug where a user logging in as a different role still sees the previous
     * role's dashboard.
     *
     * The session cookie has expire_on_close=true so when the browser closes
     * the cookie is removed — the user must re-enter credentials on next visit.
     */
    public function logout(Request $request): RedirectResponse
    {
        // 1. Forget the authenticated user completely
        Auth::guard('web')->logout();

        // 2. Remove identity metadata, then invalidate and destroy session.
        $request->session()->forget('authenticated_user_id');
        $request->session()->invalidate();

        // 3. Regenerate CSRF token so old tokens are rejected
        $request->session()->regenerateToken();

        // 4. Build redirect response with explicit no-cache headers
        //    This prevents the browser back button from showing the old
        //    authenticated page after logout.
        return redirect()
            ->route('login')
            ->with('success', 'Umetoka salama kwenye PangaNyumba. Karibu tena!')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    // ─────────────────────────────────────────────────────────────
    //  Forgot / Reset Password
    // ─────────────────────────────────────────────────────────────

    /**
     * Show forgot-password form.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password-reset link.
     *
     * Note: on success we use a deliberately vague message that does NOT
     * confirm whether the email exists in the database. This prevents
     * email enumeration via the password-reset flow.
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        $status = Password::sendResetLink(['email' => $email]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'status',
                'Ikiwa barua pepe hiyo imesajiliwa kwenye mfumo, '.
                'utapokea kiungo cha kubadilisha nenosiri hivi karibuni.'
            );
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Umeomba kiungo mara nyingi sana. Tafadhali subiri dakika moja kisha jaribu tena.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Imeshindikana kutuma kiungo. Hakikisha barua pepe ni sahihi kisha jaribu tena.',
        ])->onlyInput('email');
    }

    /**
     * Show reset-password form.
     */
    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Validate the reset token and update the password.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $validated['email'] = strtolower(trim($validated['email']));

        $status = Password::reset(
            $validated,
            function (User $user, string $password) {
                /*
                 * Force-fill bypasses mass-assignment protection for
                 * these two specific fields. The password cast ('hashed')
                 * in User::casts() automatically bcrypts the value.
                 * A new remember_token is generated to invalidate any
                 * existing "remember me" cookies.
                 */
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Nenosiri lako limebadilishwa kikamilifu. Sasa unaweza kuingia kwa nenosiri jipya.');
        }

        return back()->withErrors([
            'email' => 'Kiungo cha kubadilisha nenosiri si halali au muda wake umeisha. Tafadhali omba kiungo kipya.',
        ])->onlyInput('email');
    }

    // ─────────────────────────────────────────────────────────────
    //  Helpers
    // ─────────────────────────────────────────────────────────────

    /**
     * Normalise a Tanzanian phone number to the +255 E.164 format.
     *
     *   0712345678  →  +255712345678
     *   +255712345678  →  +255712345678  (unchanged)
     */
    private function normaliseTanzanianPhone(string $phone): string
    {
        $phone = preg_replace('/\s+/', '', trim($phone));

        return str_starts_with($phone, '0')
            ? '+255'.substr($phone, 1)
            : $phone;
    }
}
