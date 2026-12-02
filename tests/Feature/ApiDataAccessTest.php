<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiDataAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_api_lists_only_payments_for_properties_the_agent_listed(): void
    {
        $agent = User::factory()->create();
        $agentRole = Role::create(['name' => 'agent']);
        $agent->roles()->attach($agentRole);
        $otherAgent = User::factory()->create();
        $otherAgent->roles()->attach($agentRole);

        $ownPayment = $this->paymentForListedProperty($agent, $agent);
        $otherPayment = $this->paymentForListedProperty($otherAgent, $otherAgent);
        $token = $agent->createToken('test-mobile')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/payments')
            ->assertOk()
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.id', $ownPayment->id);

        $this->withToken($token)
            ->getJson('/api/v1/payments/'.$otherPayment->id)
            ->assertForbidden();

        $this->withToken($token)
            ->getJson('/api/v1/leases')
            ->assertForbidden();

        $this->withToken($token)
            ->getJson('/api/v1/applications')
            ->assertForbidden();
    }

    public function test_tenant_property_api_cannot_browse_or_open_hidden_listings(): void
    {
        $tenant = User::factory()->create();
        $tenant->roles()->attach(Role::create(['name' => 'tenant']));
        $owner = User::factory()->create();
        $available = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Nyumba inayopatikana',
            'location' => 'Dar es Salaam',
            'price' => 300000,
            'property_type' => 'apartment',
            'status' => 'available',
        ]);
        $hidden = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Nyumba iliyofichwa',
            'location' => 'Dar es Salaam',
            'price' => 300000,
            'property_type' => 'apartment',
            'status' => 'unavailable',
        ]);
        $token = $tenant->createToken('tenant-mobile')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/v1/properties?status=unavailable')
            ->assertOk()
            ->assertJsonCount(0, 'data.data');

        $this->withToken($token)
            ->getJson('/api/v1/properties/'.$hidden->id)
            ->assertNotFound();

        $this->withToken($token)
            ->getJson('/api/v1/properties?per_page=0')
            ->assertUnprocessable();

        $this->withToken($token)
            ->getJson('/api/v1/properties/'.$available->id)
            ->assertOk();
    }

    private function paymentForListedProperty(User $agent, User $owner): Payment
    {
        $tenant = User::factory()->create();
        $property = Property::create([
            'owner_id' => $owner->id,
            'listed_by_id' => $agent->id,
            'title' => 'Nyumba ya API',
            'location' => 'Dar es Salaam',
            'price' => 300000,
            'property_type' => 'apartment',
            'status' => 'rented',
        ]);
        $lease = Lease::create([
            'application_id' => 'api-access-'.$property->id,
            'property_id' => (string) $property->id,
            'tenant_id' => $tenant->id,
            'lease_number' => 'PN-ACCESS-'.$property->id,
            'start_date' => today(),
            'end_date' => today()->addYear(),
            'monthly_rent' => 300000,
            'security_deposit' => 0,
            'status' => 'active',
        ]);

        return Payment::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'amount' => 300000,
            'payment_for' => 'rent',
            'payment_method' => 'mobile_money',
            'transaction_reference' => 'API-ACCESS-'.$property->id,
            'payment_date' => today(),
            'status' => 'pending',
        ]);
    }
}
