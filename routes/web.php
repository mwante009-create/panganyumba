
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaseController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PropertyImageController;
use App\Http\Controllers\RentalApplicationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RentInvoiceController;
use App\Http\Controllers\RentPaymentController;
use App\Models\Property;
use App\Http\Controllers\RoleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $featuredProperties = Property::query()
        ->with('primaryImage')
        ->where('status', 'available')
        ->latest()
        ->take(6)
        ->get();

    return view('welcome', compact('featuredProperties'));
})->name('home');

/*
|--------------------------------------------------------------------------
| Guest authentication
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Throttle: max 10 attempts per minute per IP to protect against brute-force
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1');

    // Forgot password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    // Throttle: max 5 reset-link requests per minute per IP
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');

    // Reset password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    // Throttle: max 5 password-reset attempts per minute per IP
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:5,1')
        ->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Public property marketplace
|--------------------------------------------------------------------------
*/

Route::get('/matangazo', [PropertyController::class, 'publicIndex'])
    ->name('public.properties');

Route::get('/matangazo/{property}', [PropertyController::class, 'publicShow'])
    ->name('public.properties.show');

/*
|--------------------------------------------------------------------------
| Authenticated dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Properties
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'permission:view_properties'])->group(function () {
    Route::get('/properties', [PropertyController::class, 'index'])
        ->name('properties.index');
});

Route::middleware(['auth', 'permission:create_property'])->group(function () {
    Route::get('/properties/create', [PropertyController::class, 'create'])
        ->name('properties.create');

    Route::post('/properties', [PropertyController::class, 'store'])
        ->name('properties.store');
});

Route::middleware(['auth', 'permission:view_properties'])->get(
    '/properties/{property}',
    [PropertyController::class, 'show']
)->name('properties.show');

Route::middleware(['auth', 'permission:edit_property'])->group(function () {
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])
        ->name('properties.edit');

    Route::put('/properties/{property}', [PropertyController::class, 'update'])
        ->name('properties.update');

    Route::post('/properties/{property}/images', [PropertyImageController::class, 'store'])
        ->name('properties.images.store');

    Route::put('/properties/{property}/images/{image}/primary', [PropertyImageController::class, 'setPrimary'])
        ->name('properties.images.primary');

    Route::delete('/properties/{property}/images/{image}', [PropertyImageController::class, 'destroy'])
        ->name('properties.images.destroy');
});

Route::middleware(['auth', 'permission:delete_property'])->delete(
    '/properties/{property}',
    [PropertyController::class, 'destroy']
)->name('properties.destroy');

/*
|--------------------------------------------------------------------------
| Rental applications
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/applications', [RentalApplicationController::class, 'index'])
        ->name('applications.index');

    Route::get('/properties/{property}/apply', [RentalApplicationController::class, 'create'])
        ->name('applications.create');

    Route::post('/properties/{property}/apply', [RentalApplicationController::class, 'store'])
        ->name('applications.store');

    Route::get('/applications/{application}', [RentalApplicationController::class, 'show'])
        ->name('applications.show');

    Route::put('/applications/{application}/approve', [RentalApplicationController::class, 'approve'])
        ->middleware('permission:manage_applications')
        ->name('applications.approve');

    Route::put('/applications/{application}/reject', [RentalApplicationController::class, 'reject'])
        ->middleware('permission:manage_applications')
        ->name('applications.reject');

    Route::put('/applications/{application}/cancel', [RentalApplicationController::class, 'cancel'])
        ->middleware('permission:create_application')
        ->name('applications.cancel');
});

/*
|--------------------------------------------------------------------------
| Leases
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/leases', [LeaseController::class, 'index'])
        ->name('leases.index');

    Route::get('/leases/{lease}', [LeaseController::class, 'show'])
        ->name('leases.show');

    Route::get('/leases/{lease}/contract', [LeaseController::class, 'contract'])
        ->name('leases.contract');

    Route::post('/leases/{lease}/contract-invoice', [LeaseController::class, 'createContractInvoice'])
        ->name('leases.contract-invoice');

    Route::get('/applications/{application}/lease/create', [LeaseController::class, 'create'])
        ->middleware('permission:manage_applications')
        ->name('leases.create');

    Route::post('/applications/{application}/lease', [LeaseController::class, 'store'])
        ->middleware('permission:manage_applications')
        ->name('leases.store');

    Route::put('/leases/{lease}/renew', [LeaseController::class, 'renew'])
        ->middleware('permission:manage_applications')
        ->name('leases.renew');

    Route::put('/leases/{lease}/terminate', [LeaseController::class, 'terminate'])
        ->middleware('permission:manage_applications')
        ->name('leases.terminate');
});

/*
|--------------------------------------------------------------------------
| Rent invoices
|--------------------------------------------------------------------------
*/

// Tenants must always be able to see and pay their own invoices. Individual
// controller authorization limits every record to its tenant/owner/admin.
Route::middleware('auth')->group(function () {
    Route::get('/maintenance', [MaintenanceRequestController::class, 'index'])
        ->name('maintenance.index');
    Route::get('/maintenance/create', [MaintenanceRequestController::class, 'create'])
        ->name('maintenance.create');
    Route::post('/maintenance', [MaintenanceRequestController::class, 'store'])
        ->name('maintenance.store');
    Route::get('/maintenance/{maintenanceRequest}', [MaintenanceRequestController::class, 'show'])
        ->name('maintenance.show');
    Route::put('/maintenance/{maintenanceRequest}', [MaintenanceRequestController::class, 'update'])
        ->name('maintenance.update');
    Route::put('/maintenance/{maintenanceRequest}/cancel', [MaintenanceRequestController::class, 'cancel'])
        ->name('maintenance.cancel');
});

Route::middleware('auth')->group(function () {
    Route::get('/rent-invoices', [RentInvoiceController::class, 'index'])
        ->name('rent-invoices.index');
});

Route::middleware(['auth', 'permission:manage_payments'])->group(function () {
    Route::get('/rent-invoices/create', [RentInvoiceController::class, 'create'])
        ->name('rent-invoices.create');

    Route::post('/rent-invoices', [RentInvoiceController::class, 'store'])
        ->name('rent-invoices.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/rent-invoices/{rentInvoice}/pay', [RentPaymentController::class, 'create'])
        ->name('rent-payments.create');

    Route::post('/rent-invoices/{rentInvoice}/pay', [RentPaymentController::class, 'store'])
        ->name('rent-payments.store');
});

Route::middleware('auth')->get(
    '/rent-invoices/{rentInvoice}',
    [RentInvoiceController::class, 'show']
)->name('rent-invoices.show');

Route::middleware(['auth', 'permission:manage_payments'])->group(function () {
    Route::delete('/rent-invoices/{rentInvoice}', [RentInvoiceController::class, 'destroy'])
        ->name('rent-invoices.destroy');
});

/*
|--------------------------------------------------------------------------
| Generic payments / legacy-compatible browser endpoints
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/payments', [PaymentController::class, 'index'])
        ->middleware('permission:view_payments')
        ->name('payments.index');

    Route::get('/payments/create', [PaymentController::class, 'create'])
        ->middleware('permission:create_payment')
        ->name('payments.create');

    Route::post('/payments', [PaymentController::class, 'store'])
        ->middleware('permission:create_payment')
        ->name('payments.store');

    Route::get('/payments/{payment}', [PaymentController::class, 'show'])
        ->middleware('permission:view_payments')
        ->name('payments.show');

    Route::put('/payments/{payment}/paid', [PaymentController::class, 'markPaid'])
        ->middleware('permission:manage_payments')
        ->name('payments.paid');

    Route::put('/payments/{payment}/failed', [PaymentController::class, 'markFailed'])
        ->middleware('permission:manage_payments')
        ->name('payments.failed');

    Route::put('/payments/{payment}/reverse', [PaymentController::class, 'reverse'])
        ->middleware('permission:manage_payments')
        ->name('payments.reverse');
});

/*
|--------------------------------------------------------------------------
| Rent payment receipts and approvals
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/rent-payments/{payment}', [RentPaymentController::class, 'show'])
        ->name('rent-payments.show');

    Route::get('/rent-payments/{payment}/receipt', [RentPaymentController::class, 'receipt'])
        ->name('rent-payments.receipt');

    Route::post('/rent-invoices/{rentInvoice}/pay/selcom', [\App\Http\Controllers\SelcomPaymentController::class, 'initiate'])
        ->middleware('permission:create_payment')
        ->name('rent-payments.selcom');
});

Route::middleware(['auth', 'permission:manage_payments'])->group(function () {
    Route::post('/rent-payments/{payment}/mark-paid', [RentPaymentController::class, 'markPaid'])
        ->name('rent-payments.mark-paid');

    Route::post('/rent-payments/{payment}/mark-failed', [RentPaymentController::class, 'markFailed'])
        ->name('rent-payments.mark-failed');

    Route::post('/rent-payments/{payment}/reverse', [RentPaymentController::class, 'reverse'])
        ->name('rent-payments.reverse');
});

/*
|--------------------------------------------------------------------------
| Notifications
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::put('/notifications/{notification}/read', [NotificationController::class, 'markRead'])
        ->name('notifications.read');

    Route::put('/notifications/read-all', [NotificationController::class, 'markAllRead'])
        ->name('notifications.read-all');

    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])
        ->name('notifications.destroy');
});

/*
|--------------------------------------------------------------------------
| Roles & permissions
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin', 'permission:manage_roles'])
    ->group(function () {
        Route::resource('roles', RoleController::class)
            ->except(['show']);

        Route::resource('permissions', PermissionController::class)
            ->except(['show']);
    });

/*
|--------------------------------------------------------------------------
| Reports
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin', 'permission:view_reports'])->group(function () {
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/properties', [ReportController::class, 'properties'])
        ->name('reports.properties');

    Route::get('/reports/applications', [ReportController::class, 'applications'])
        ->name('reports.applications');

    Route::get('/reports/leases', [ReportController::class, 'leases'])
        ->name('reports.leases');

    Route::get('/reports/payments', [ReportController::class, 'payments'])
        ->name('reports.payments');

    Route::get('/reports/payments/export', [ReportController::class, 'exportPayments'])
        ->name('reports.payments.export');
});

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
|
| Admin access is controlled by the admin role. Permission checks remain
| available inside the panel and admin users are treated as superusers.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/users', [AdminController::class, 'users'])
            ->name('users');

        Route::post('/users', [AdminUserController::class, 'store'])
            ->name('users.store');

        Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])
            ->name('users.role');

        Route::put('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])
            ->name('users.toggle');

        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('/properties', [AdminController::class, 'properties'])
            ->name('properties');

        Route::get('/applications', [AdminController::class, 'applications'])
            ->name('applications');

        Route::get('/leases', [AdminController::class, 'leases'])
            ->name('leases');

        Route::get('/payments', [AdminController::class, 'payments'])
            ->name('payments');

        Route::get('/audit-logs', [AdminController::class, 'auditLogs'])
            ->name('audit-logs');

        Route::get('/settings', [AdminSettingController::class, 'index'])
            ->name('settings');

        Route::put('/settings', [AdminSettingController::class, 'update'])
            ->name('settings.update');
    });
