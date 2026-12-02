<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeaseController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\RentalApplicationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/selcom')->group(function () {
    Route::post('/lookup', [\App\Http\Controllers\SelcomPaymentController::class, 'lookup'])->name('selcom.lookup');
    Route::post('/validation', [\App\Http\Controllers\SelcomPaymentController::class, 'validatePayment'])->name('selcom.validation');
    Route::post('/notification', [\App\Http\Controllers\SelcomPaymentController::class, 'notify'])->name('selcom.notification');
});

Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Public Authentication
    |--------------------------------------------------------------------------
    */

    Route::post('/register', [
        AuthController::class,
        'register',
    ])->middleware('throttle:5,1');

    Route::post('/login', [
        AuthController::class,
        'login',
    ])->middleware('throttle:10,1');

    /*
    |--------------------------------------------------------------------------
    | Protected API
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:sanctum')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Authentication / Profile
        |--------------------------------------------------------------------------
        */

        Route::get('/me', [
            AuthController::class,
            'me',
        ]);

        Route::post('/logout', [
            AuthController::class,
            'logout',
        ]);

        Route::post('/logout-all', [
            AuthController::class,
            'logoutAll',
        ]);

        Route::get('/tokens', [
            AuthController::class,
            'tokens',
        ]);

        Route::delete('/tokens/{token}', [
            AuthController::class,
            'revokeToken',
        ]);

        Route::put('/profile', [
            ProfileController::class,
            'update',
        ]);

        Route::put('/profile/password', [
            ProfileController::class,
            'changePassword',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Properties
        |--------------------------------------------------------------------------
        */

        Route::get('/properties', [
            PropertyController::class,
            'index',
        ]);

        Route::get('/properties/mine', [
            PropertyController::class,
            'mine',
        ]);

        Route::get('/properties/{property}', [
            PropertyController::class,
            'show',
        ]);

        Route::post('/properties', [
            PropertyController::class,
            'store',
        ]);

        Route::put('/properties/{property}', [
            PropertyController::class,
            'update',
        ]);

        Route::delete('/properties/{property}', [
            PropertyController::class,
            'destroy',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Rental Applications
        |--------------------------------------------------------------------------
        */

        Route::get('/applications', [
            RentalApplicationController::class,
            'index',
        ]);

        Route::post('/properties/{property}/apply', [
            RentalApplicationController::class,
            'store',
        ]);

        Route::get('/applications/{application}', [
            RentalApplicationController::class,
            'show',
        ]);

        Route::post('/applications/{application}/approve', [
            RentalApplicationController::class,
            'approve',
        ]);

        Route::post('/applications/{application}/reject', [
            RentalApplicationController::class,
            'reject',
        ]);

        Route::post('/applications/{application}/cancel', [
            RentalApplicationController::class,
            'cancel',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Leases
        |--------------------------------------------------------------------------
        */

        Route::get('/leases', [
            LeaseController::class,
            'index',
        ]);

        Route::get('/leases/{lease}', [
            LeaseController::class,
            'show',
        ]);

        Route::post('/applications/{application}/lease', [
            LeaseController::class,
            'store',
        ]);

        Route::post('/leases/{lease}/terminate', [
            LeaseController::class,
            'terminate',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */

        Route::get('/payments', [
            PaymentController::class,
            'index',
        ]);

        Route::get('/payments/{payment}', [
            PaymentController::class,
            'show',
        ]);

        Route::post('/leases/{lease}/payments', [
            PaymentController::class,
            'store',
        ]);

        Route::post('/payments/{payment}/paid', [
            PaymentController::class,
            'markPaid',
        ]);

        Route::post('/payments/{payment}/failed', [
            PaymentController::class,
            'markFailed',
        ]);

        Route::post('/payments/{payment}/reverse', [
            PaymentController::class,
            'reverse',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Admin API
        |--------------------------------------------------------------------------
        */

        Route::prefix('admin')
            ->middleware('role:admin')
            ->group(function () {

                Route::get('/dashboard', [
                    AdminController::class,
                    'dashboard',
                ]);
            });
    });
});
