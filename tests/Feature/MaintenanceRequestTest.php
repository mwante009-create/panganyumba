<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_can_report_a_problem_for_an_active_lease(): void
    {
        [$tenant, , $lease] = $this->rentalSetup();

        $this->actingAs($tenant)->post(route('maintenance.store'), [
            'lease_id' => $lease->id,
            'subject' => 'Bomba linavuja',
            'description' => 'Bomba la jikoni linavuja tangu jana.',
            'priority' => 'normal',
        ])->assertRedirect();

        $this->assertDatabaseHas('maintenance_requests', [
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'subject' => 'Bomba linavuja',
            'status' => 'open',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $lease->property->owner_id,
            'type' => 'maintenance_request',
        ]);
    }

    public function test_property_owner_can_update_a_maintenance_request(): void
    {
        [$tenant, $owner, $lease] = $this->rentalSetup();
        $request = MaintenanceRequest::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'subject' => 'Umeme',
            'description' => 'Taa hazifanyi kazi.',
            'priority' => 'urgent',
            'status' => 'open',
        ]);

        $this->actingAs($owner)->put(route('maintenance.update', $request), [
            'status' => 'resolved',
            'owner_response' => 'Fundi amebadilisha swichi.',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertDatabaseHas('maintenance_requests', [
            'id' => $request->id,
            'status' => 'resolved',
            'owner_response' => 'Fundi amebadilisha swichi.',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $tenant->id,
            'type' => 'maintenance_updated',
        ]);
    }

    public function test_an_unrelated_owner_cannot_update_a_maintenance_request(): void
    {
        [$tenant, , $lease] = $this->rentalSetup();
        $otherOwner = User::factory()->create();
        $otherOwner->roles()->attach(Role::create(['name' => 'other_owner']));
        $request = MaintenanceRequest::create([
            'lease_id' => $lease->id,
            'tenant_id' => $tenant->id,
            'subject' => 'Umeme',
            'description' => 'Taa hazifanyi kazi.',
            'priority' => 'urgent',
            'status' => 'open',
        ]);

        $this->actingAs($otherOwner)->put(route('maintenance.update', $request), [
            'status' => 'resolved',
            'owner_response' => 'Imetatuliwa.',
        ])->assertForbidden();
    }

    private function rentalSetup(): array
    {
        $tenant = User::factory()->create();
        $owner = User::factory()->create();
        $tenantRole = Role::create(['name' => 'tenant']);
        $ownerRole = Role::create(['name' => 'owner']);
        $tenant->roles()->attach($tenantRole);
        $owner->roles()->attach($ownerRole);

        $property = Property::create([
            'owner_id' => $owner->id,
            'title' => 'Nyumba ya majaribio',
            'location' => 'Dar es Salaam',
            'price' => 450000,
            'property_type' => 'house',
            'status' => 'rented',
        ]);
        $application = RentalApplication::create([
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'status' => 'approved',
            'applied_at' => now(),
        ]);
        $lease = Lease::create([
            'application_id' => $application->id,
            'property_id' => $property->id,
            'tenant_id' => $tenant->id,
            'lease_number' => 'PN-MAINT-'.uniqid(),
            'start_date' => now()->subMonth()->toDateString(),
            'end_date' => now()->addMonths(11)->toDateString(),
            'monthly_rent' => 450000,
            'security_deposit' => 450000,
            'status' => 'active',
        ]);

        return [$tenant, $owner, $lease];
    }
}
