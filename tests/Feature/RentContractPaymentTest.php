<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Property;
use App\Models\RentInvoice;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentContractPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_invoice_total_uses_monthly_rent_times_selected_months(): void
    {
        [$tenant, $lease] = $this->createActiveLease();

        $response = $this->actingAs($tenant)
            ->post(route('leases.contract-invoice', $lease), [
                'months' => 4,
            ]);

        $invoice = RentInvoice::query()->sole();

        $response->assertRedirect(route('rent-payments.create', $invoice));
        $this->assertSame(4, $invoice->contract_months);
        $this->assertSame('500000.00', $invoice->total_amount);
        $this->assertSame('500000.00', $invoice->rent_amount);
    }

    public function test_tenant_can_open_contract_only_after_full_invoice_payment(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $invoice = RentInvoice::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'invoice_number' => 'CNT-TEST-000001',
            'billing_month' => $lease->start_date->format('Y-m'),
            'contract_months' => 4,
            'contract_start_date' => $lease->start_date,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'rent_amount' => 500000,
            'late_fee' => 0,
            'total_amount' => 500000,
            'paid_amount' => 0,
            'status' => 'unpaid',
        ]);

        $this->actingAs($tenant)
            ->get(route('leases.contract', ['lease' => $lease, 'months' => 4]))
            ->assertRedirect(route('rent-invoices.show', $invoice));

        Payment::create([
            'rent_invoice_id' => $invoice->id,
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 500000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'payment_date' => now()->toDateString(),
            'billing_month' => $invoice->billing_month,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        $invoice->updatePaymentStatus();

        $this->get(route('leases.contract', ['lease' => $lease, 'months' => 4]))
            ->assertOk()
            ->assertSee($lease->lease_number)
            ->assertSee('TZS 500,000');
    }

    public function test_contract_request_without_an_invoice_shows_next_step_instead_of_an_error(): void
    {
        [$tenant, $lease] = $this->createActiveLease();

        $this->actingAs($tenant)
            ->get(route('leases.contract', ['lease' => $lease, 'months' => 3]))
            ->assertRedirect(route('leases.show', $lease).'#contract-section')
            ->assertSessionHas('warning', fn ($message) => str_contains($message, 'hakuna ankara'));
    }

    public function test_contract_request_with_payment_waiting_for_confirmation_gives_a_clear_message(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');
        Payment::create([
            'rent_invoice_id' => $invoice->id,
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 200000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'payment_date' => now()->toDateString(),
            'billing_month' => $invoice->billing_month,
            'status' => 'pending',
        ]);

        $this->actingAs($tenant)
            ->get(route('leases.contract', ['lease' => $lease, 'months' => 4]))
            ->assertRedirect(route('rent-invoices.show', $invoice))
            ->assertSessionHas('info', fn ($message) => str_contains($message, 'yanasubiri kuthibitishwa'));
    }

    public function test_pending_payments_reduce_the_amount_available_for_another_payment(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');
        Payment::create([
            'rent_invoice_id' => $invoice->id,
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 200000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'payment_date' => now()->toDateString(),
            'billing_month' => $invoice->billing_month,
            'status' => 'pending',
        ]);

        $this->actingAs($tenant)
            ->get(route('rent-payments.create', $invoice))
            ->assertOk()
            ->assertSee('300,000')
            ->assertSee('200,000 zinasubiri uthibitisho');
    }

    public function test_fully_reserved_invoice_does_not_show_a_second_payment_form(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');
        Payment::create([
            'rent_invoice_id' => $invoice->id,
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 500000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'payment_date' => now()->toDateString(),
            'billing_month' => $invoice->billing_month,
            'status' => 'pending',
        ]);

        $this->actingAs($tenant)
            ->get(route('rent-payments.create', $invoice))
            ->assertRedirect(route('rent-invoices.show', $invoice))
            ->assertSessionHas('info', fn ($message) => str_contains($message, 'Subiri ujumbe'));
    }

    public function test_cancelled_contract_invoice_can_be_replaced(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $this->createContractInvoice($tenant, $lease, 'cancelled');

        $this->actingAs($tenant)
            ->post(route('leases.contract-invoice', $lease), ['months' => 4])
            ->assertRedirect();

        $this->assertSame(2, RentInvoice::count());
        $this->assertSame('cancelled', RentInvoice::oldest('id')->first()->status);
        $this->assertSame('unpaid', RentInvoice::latest('id')->first()->status);
    }

    public function test_tenant_payment_submission_saves_normalized_payer_phone_and_reference(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');

        $this->actingAs($tenant)
            ->post(route('rent-payments.store', $invoice), [
                'amount' => 250000,
                'payment_method' => 'mobile_money',
                'network_provider' => 'mpesa',
                'payer_phone' => '0712345678',
                'transaction_reference' => 'MPESA-TEST-12345',
                'payment_date' => now()->toDateString(),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'rent_invoice_id' => $invoice->id,
            'payer_phone' => '+255712345678',
            'transaction_reference' => 'MPESA-TEST-12345',
            'status' => 'pending',
        ]);
    }

    public function test_approving_the_same_payment_twice_does_not_send_duplicate_notification(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::create(['name' => 'admin']));
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');
        $payment = Payment::create([
            'rent_invoice_id' => $invoice->id,
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 500000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'MPESA-IDEMPOTENT-1',
            'payment_date' => now()->toDateString(),
            'billing_month' => $invoice->billing_month,
            'status' => 'pending',
        ]);

        $before = Notification::where('user_id', $tenant->id)->count();

        $this->actingAs($admin)
            ->post(route('rent-payments.mark-paid', $payment))
            ->assertRedirect();
        $afterFirstApproval = Notification::where('user_id', $tenant->id)->count();
        $this->post(route('rent-payments.mark-paid', $payment))
            ->assertRedirect();

        $this->assertDatabaseHas('rent_invoices', [
            'id' => $invoice->id,
            'status' => 'paid',
            'paid_amount' => 500000,
        ]);
        $this->assertGreaterThan($before, $afterFirstApproval);
        $this->assertSame($afterFirstApproval, Notification::where('user_id', $tenant->id)->count());
        $this->assertSame(1, Notification::where('user_id', $tenant->id)->where('type', 'payment_confirmed')->count());
    }

    public function test_invoice_is_not_overdue_until_the_due_date_has_passed(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');

        $invoice->update(['due_date' => today()->toDateString()]);
        $invoice->updatePaymentStatus();
        $this->assertFalse($invoice->fresh()->isOverdue());
        $this->assertSame('unpaid', $invoice->fresh()->status);

        $invoice->update(['due_date' => today()->subDay()->toDateString()]);
        $invoice->updatePaymentStatus();
        $this->assertTrue($invoice->fresh()->isOverdue());
        $this->assertSame('overdue', $invoice->fresh()->status);
    }

    public function test_lease_remains_active_through_its_end_date(): void
    {
        [, $lease] = $this->createActiveLease();

        $lease->update(['end_date' => today()->toDateString()]);
        $lease->refreshStatus();
        $this->assertSame('active', $lease->fresh()->status);

        $lease->update(['end_date' => today()->subDay()->toDateString()]);
        $lease->refreshStatus();
        $this->assertSame('expired', $lease->fresh()->status);
    }

    public function test_payment_details_page_renders_without_a_blade_parse_error(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::create(['name' => 'admin']));
        $payment = Payment::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 125000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'PAYMENT-VIEW-123',
            'payment_date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('payments.show', $payment))
            ->assertOk()
            ->assertSee('Yanasubiri Uthibitisho')
            ->assertSee('PAYMENT-VIEW-123');
    }

    public function test_selcom_is_disabled_cleanly_until_provider_configuration_exists(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $this->grantPaymentCreation($tenant);
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');
        config(['services.selcom' => [
            'base_url' => null, 'api_key' => null, 'api_secret' => null,
            'vendor' => null, 'pin' => null, 'callback_token' => null,
        ]]);

        $this->actingAs($tenant)
            ->post(route('rent-payments.selcom', $invoice), [
                'amount' => 100000,
                'payer_phone' => '0712345678',
            ])
            ->assertRedirect(route('rent-invoices.show', $invoice))
            ->assertSessionHas('error');

        $this->assertSame(0, Payment::count());
    }

    public function test_selcom_callback_requires_token_and_confirms_payment_idempotently(): void
    {
        [$tenant, $lease] = $this->createActiveLease();
        $invoice = $this->createContractInvoice($tenant, $lease, 'unpaid');
        $payment = Payment::create([
            'rent_invoice_id' => $invoice->id,
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 500000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'network_provider' => 'selcom',
            'payer_phone' => '+255712345678',
            'transaction_reference' => 'PN-SEL-TEST-1',
            'payment_date' => today(),
            'billing_month' => $invoice->billing_month,
            'status' => 'pending',
        ]);
        config(['services.selcom.callback_token' => 'test-selcom-callback-token']);
        $payload = [
            'utilityref' => (string) $payment->id,
            'amount' => '500000',
            'transid' => 'WALLET-TXN-123',
            'reference' => 'SELCOM-REF-123',
            'msisdn' => '255712345678',
        ];

        $this->postJson(route('selcom.notification'), $payload)
            ->assertUnauthorized();
        $this->assertSame('pending', $payment->fresh()->status);

        $this->withToken('test-selcom-callback-token')
            ->postJson(route('selcom.validation'), $payload)
            ->assertOk()
            ->assertJsonPath('resultcode', '000');

        $this->withToken('test-selcom-callback-token')
            ->postJson(route('selcom.notification'), $payload)
            ->assertOk()
            ->assertJsonPath('resultcode', '000');
        $receipt = $payment->fresh()->receipt_number;
        $notificationCount = Notification::where('user_id', $tenant->id)
            ->where('type', 'payment_confirmed')->count();

        $this->withToken('test-selcom-callback-token')
            ->postJson(route('selcom.notification'), $payload)
            ->assertOk()
            ->assertJsonPath('resultcode', '000');

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame('PN-SEL-TEST-1', $payment->fresh()->transaction_reference);
        $this->assertSame('WALLET-TXN-123', $payment->fresh()->gateway_transaction_id);
        $this->assertSame('SELCOM-REF-123', $payment->fresh()->gateway_reference);
        $this->assertSame($receipt, $payment->fresh()->receipt_number);
        $this->assertSame($notificationCount, Notification::where('user_id', $tenant->id)
            ->where('type', 'payment_confirmed')->count());
        $this->assertSame('paid', $invoice->fresh()->status);
    }

    private function grantPaymentCreation(User $tenant): void
    {
        $role = $tenant->roles()->firstOrFail();
        $permission = Permission::create([
            'name' => 'create_payment',
            'description' => 'Create a rental payment request.',
        ]);
        $role->permissions()->attach($permission);
    }

    private function createContractInvoice(User $tenant, Lease $lease, string $status): RentInvoice
    {
        return RentInvoice::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'invoice_number' => 'CNT-TEST-'.strtoupper(uniqid()),
            'billing_month' => $lease->start_date->format('Y-m'),
            'contract_months' => 4,
            'contract_start_date' => $lease->start_date,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'rent_amount' => 500000,
            'late_fee' => 0,
            'total_amount' => 500000,
            'paid_amount' => 0,
            'status' => $status,
        ]);
    }

    private function createActiveLease(): array
    {
        $tenant = User::factory()->create();
        $tenantRole = Role::create(['name' => 'tenant']);
        $tenant->roles()->attach($tenantRole);

        $owner = User::factory()->create();
        $property = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Nyumba ya Jaribio',
            'location' => 'Dar es Salaam',
            'price' => 125000,
            'property_type' => 'apartment',
            'status' => 'rented',
        ]);

        $lease = Lease::create([
            'application_id' => 'test-application-'.$tenant->id,
            'property_id' => (string) $property->id,
            'tenant_id' => $tenant->id,
            'lease_number' => 'PN-TEST-'.$tenant->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addYear()->toDateString(),
            'monthly_rent' => 125000,
            'security_deposit' => 0,
            'status' => 'active',
        ]);

        return [$tenant, $lease];
    }
}
