<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_active_user_can_log_in_normally(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.test',
            'password' => Hash::make('correct-password'),
            'is_active' => true,
        ]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'correct-password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_notifications_are_available_to_any_authenticated_user(): void
    {
        $user = User::factory()->create();

        Notification::create([
            'user_id' => $user->id,
            'type' => 'system',
            'title' => 'Karibu PangaNyumba',
            'message' => 'Ujumbe wako unaonekana salama hapa.',
        ]);

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Taarifa zote muhimu za mfumo')
            ->assertSee('Karibu PangaNyumba')
            ->assertSee('Developed by Mwantex');
    }

    public function test_logout_invalidates_access_to_protected_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_api_registration_normalizes_email_and_phone_before_duplicate_checks(): void
    {
        Role::create(['name' => 'tenant']);
        User::factory()->create([
            'email' => 'member@example.test',
            'phone' => '+255712345678',
        ]);

        $this->postJson('/api/v1/register', [
            'name' => 'Another User',
            'email' => 'another@example.test',
            'phone' => '0712345678',
            'password' => 'secure-password-123',
            'password_confirmation' => 'secure-password-123',
        ])->assertUnprocessable()->assertJsonValidationErrors('phone');

        $this->postJson('/api/v1/register', [
            'name' => 'Another User',
            'email' => 'MEMBER@example.test',
            'phone' => '0741234567',
            'password' => 'secure-password-123',
            'password_confirmation' => 'secure-password-123',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->assertSame(1, User::count());
    }

    public function test_api_login_and_profile_use_canonical_email_and_phone_values(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.test',
            'phone' => '+255712345678',
            'password' => 'correct-password',
        ]);

        $login = $this->postJson('/api/v1/login', [
            'email' => '  MEMBER@example.test ',
            'password' => 'correct-password',
        ])->assertOk();
        $token = $login->json('token');

        $this->withToken($token)
            ->putJson('/api/v1/profile', [
                'email' => '  MEMBER@example.test ',
                'phone' => '0712345678',
            ])
            ->assertOk()
            ->assertJsonPath('user.email', 'member@example.test')
            ->assertJsonPath('user.phone', '+255712345678');

        $other = User::factory()->create(['phone' => '+255741234567']);
        $this->withToken($token)
            ->putJson('/api/v1/profile', ['phone' => '0741234567'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('phone');

        $this->assertSame('+255741234567', $other->fresh()->phone);
    }

    public function test_a_new_login_gets_a_clean_session_and_correct_identity(): void
    {
        $firstUser = User::factory()->create(['is_active' => true]);
        $secondUser = User::factory()->create(['is_active' => true]);

        $this->post(route('login'), [
            'email' => $firstUser->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->post(route('login'), [
            'email' => $secondUser->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($secondUser);
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee($secondUser->name)
            ->assertDontSee($firstUser->email);
    }
}
