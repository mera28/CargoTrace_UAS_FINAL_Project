<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationsDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $operator;
    protected User $customer;
    protected Shipment $shipment;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin Officer',
            'email' => 'admin.ops@cargotrace.com',
        ]);

        $this->operator = User::factory()->create([
            'role' => 'operator',
            'name' => 'Port Operator',
            'email' => 'operator.ops@cargotrace.com',
        ]);

        $this->customer = User::factory()->create([
            'role' => 'customer',
            'name' => 'Client Shipper',
            'email' => 'client.ops@cargotrace.com',
        ]);

        $carrier = Carrier::create([
            'name' => 'Maersk Line',
            'code' => 'MSK',
            'type' => 'SEA',
            'is_active' => true,
        ]);

        $origin = Location::create([
            'code' => 'IDJKT',
            'name' => 'Port of Tanjung Priok',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'region' => 'Southeast Asia',
            'latitude' => -6.1054,
            'longitude' => 106.8837,
        ]);

        $destination = Location::create([
            'code' => 'NLRTM',
            'name' => 'Port of Rotterdam',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'region' => 'Europe',
            'latitude' => 51.9044,
            'longitude' => 4.4298,
        ]);

        $this->shipment = Shipment::create([
            'shipment_number' => 'CT-2026-TEST',
            'customer_id' => $this->customer->id,
            'carrier_id' => $carrier->id,
            'origin_location_id' => $origin->id,
            'destination_location_id' => $destination->id,
            'current_status' => 'IN_TRANSIT',
            'cargo_type' => 'Electronic Parts',
            'total_weight' => 5000,
            'total_volume' => 15,
            'expected_departure' => now()->subDays(5),
            'expected_arrival' => now()->addDays(15),
            'is_delayed' => false,
            'delay_hours' => 0,
        ]);
    }

    public function test_guest_cannot_access_operations_directories(): void
    {
        $this->get('/tracking-events')->assertRedirect('/login');
        $this->get('/exceptions')->assertRedirect('/login');
    }

    public function test_customer_is_forbidden_from_accessing_operations_directories(): void
    {
        $this->actingAs($this->customer)->get('/tracking-events')->assertForbidden();
        $this->actingAs($this->customer)->get('/exceptions')->assertForbidden();
    }

    public function test_admin_and_operator_can_view_tracking_events_directory(): void
    {
        TrackingEvent::create([
            'shipment_id' => $this->shipment->id,
            'status' => 'IN_TRANSIT',
            'location_name' => 'Suez Canal Waypoint',
            'latitude' => 29.9753,
            'longitude' => 32.5599,
            'description' => 'Vessel transiting northbound canal sector',
            'event_time' => now(),
            'recorded_by' => $this->operator->id,
        ]);

        // As Admin
        $responseAdmin = $this->actingAs($this->admin)->get('/tracking-events');
        $responseAdmin->assertOk()
            ->assertSee('CT-2026-TEST')
            ->assertSee('Suez Canal Waypoint')
            ->assertSee('Vessel transiting northbound canal sector');

        // As Operator
        $responseOperator = $this->actingAs($this->operator)->get('/tracking-events');
        $responseOperator->assertOk()
            ->assertSee('CT-2026-TEST')
            ->assertSee('IN_TRANSIT');
    }

    public function test_admin_and_operator_can_view_exceptions_directory_and_resolve_incident(): void
    {
        $exception = ShipmentException::create([
            'shipment_id' => $this->shipment->id,
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'status' => 'OPEN',
            'description' => 'Documentation review requested by customs authority at waypoint',
            'detected_at' => now(),
            'reported_by' => $this->operator->id,
        ]);

        // View as Operator
        $response = $this->actingAs($this->operator)->get('/exceptions');
        $response->assertOk()
            ->assertSee('CUSTOMS_HOLD')
            ->assertSee('CT-2026-TEST')
            ->assertSee('Documentation review requested');

        // Resolve action directly
        $resolveResponse = $this->actingAs($this->operator)
            ->from('/exceptions')
            ->patch("/exceptions/{$exception->id}/status", [
                'status' => 'RESOLVED',
            ]);

        $resolveResponse->assertRedirect('/exceptions');

        $this->assertDatabaseHas('shipment_exceptions', [
            'id' => $exception->id,
            'status' => 'RESOLVED',
        ]);
    }
}
