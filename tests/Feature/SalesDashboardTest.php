<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Order;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\Role;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class SalesDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->withoutVite();
        
        $this->organizerRole = Role::firstOrCreate(['name' => 'organizer']);
        
        $this->user = User::factory()->create();
        $this->user->roles()->attach($this->organizerRole);

        $this->organization = Organization::factory()->create(['status' => 'approved']);
        $this->organization->members()->create([
            'user_id' => $this->user->id,
            'member_role' => 'owner',
            'status' => 'active',
            'joined_at' => now(),
        ]);
        
        $this->event = Event::factory()->create([
            'organization_id' => $this->organization->id,
            'starts_at' => Carbon::now()->addDays(5)
        ]);
        
        $this->ticketType = TicketType::factory()->create([
            'event_id' => $this->event->id,
            'price' => 100000,
            'capacity' => 100,
            'sold_quantity' => 2,
        ]);
    }

    public function test_dashboard_requires_authentication()
    {
        $response = $this->get(route('organizer.dashboard'));
        $response->assertRedirect('/login');
    }

    public function test_dashboard_renders_metrics()
    {
        // Create a paid order
        Order::factory()->create([
            'event_id' => $this->event->id,
            'user_id' => User::factory()->create()->id,
            'status' => 'paid',
            'total_amount' => 200000,
            'ticket_refund_total' => 0,
            'participant_fee_refund_total' => 0,
            'commission_reversal_total' => 0,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('organizer.dashboard'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Organizer/Dashboard')
            ->has('metrics')
            ->where('metrics.grossSales', 200000)
            ->where('metrics.platformCommission', 10000)
            ->where('metrics.organizerNet', 190000)
        );
    }
}
