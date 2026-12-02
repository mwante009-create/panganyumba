<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RentInvoice;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiPaymentSettlementTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_payment_approval_and_reversal_keep_invoice_totals_in_sync(): void
    {
        [$tenant, $lease] = $this->createLease();
        $admin = $this->admin();
        $invoice = $this->createInvoice($tenant, $lease);
        $payment = Payment::create([
            'rent_invoice_id' => $invoice->id,
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 500000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'API-SETTLE-1',
            'payment_date' => now()->toDateString(),
            'status' => 'pending',
        ]);
        $token = $admin->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson("/api/v1/payments/{$payment->id}/paid")
            ->assertOk()
            ->assertJsonPath('payment.status', 'paid');
        $this->assertDatabaseHas('rent_invoices', [
            'id' => $invoice->id,
            'status' => 'paid',
            'paid_amount' => 500000,
        ]);
        $this->assertNotEmpty($payment->fresh()->receipt_number);

        $this->withToken($token)->postJson("/api/v1/payments/{$payment->id}/reverse")
            ->assertOk()
            ->assertJsonPath('payment.status', 'reversed');
        $this->assertDatabaseHas('rent_invoices', [
            'id' => $invoice->id,
            'status' => 'unpaid',
            'paid_amount' => 0,
        ]);
    }

    public function test_api_rejects_payment_that_would_overpay_a_rent_invoice(): void
    {
        [$tenant, $lease] = $this->createLease();
        $admin = $this->admin();
        $invoice = $this->createInvoice($tenant, $lease);
        $token = $admin->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson("/api/v1/leases/{$lease->id}/payments", [
            'rent_invoice_id' => $invoice->id,
            'amount' => 500001,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'payment_date' => now()->toDateString(),
        ])->assertUnprocessable()->assertJsonValidationErrors('amount');

        $this->assertSame(0, Payment::where('rent_invoice_id', $invoice->id)->count());
    }

    public function test_api_payment_requests_reserve_invoice_balance_for_other_requests(): void
    {
        [$tenant, $lease] = $this->createLease();
        $admin = $this->admin();
        $invoice = $this->createInvoice($tenant, $lease);
        $token = $admin->createToken('test')->plainTextToken;

        $this->withToken($token)->postJson("/api/v1/leases/{$lease->id}/payments", [
            'rent_invoice_id' => $invoice->id,
            'amount' => 300000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'payment_date' => now()->toDateString(),
        ])->assertCreated();

        $this->withToken($token)->postJson("/api/v1/leases/{$lease->id}/payments", [
            'rent_invoice_id' => $invoice->id,
            'amount' => 250000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'payment_date' => now()->toDateString(),
        ])->assertUnprocessable()->assertJsonValidationErrors('amount');
    }

    private function createLease(): array
    {
        $tenant = User::factory()->create();
        $tenant->roles()->attach(Role::create(['name' => 'tenant']));
        $owner = User::factory()->create();
        $property = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Nyumba API',
            'location' => 'Dar es Salaam',
            'price' => 125000,
            'property_type' => 'apartment',
            'status' => 'rented',
        ]);
        $lease = Lease::create([
            'application_id' => 'api-payment-'.$tenant->id,
            'property_id' => (string) $property->id,
            'tenant_id' => $tenant->id,
            'lease_number' => 'PN-API-'.$tenant->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addYear()->toDateString(),
            'monthly_rent' => 125000,
            'security_deposit' => 0,
            'status' => 'active',
        ]);

        return [$tenant, $lease];
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::create(['name' => 'admin']));

        return $admin;
    }

    private function createInvoice(User $tenant, Lease $lease): RentInvoice
    {
        return RentInvoice::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'invoice_number' => 'API-CNT-'.uniqid(),
            'billing_month' => now()->format('Y-m'),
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
    }
}
