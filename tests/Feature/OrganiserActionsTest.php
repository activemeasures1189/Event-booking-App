<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganiserActionsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function an_organiser_can_log_in_and_view_their_specific_dashboard()
    {
        $organiser = User::factory()->create([
            'type' => 'organiser',
            'password' => bcrypt('password'),
        ]);

        $this->actingAs($organiser);

        // Use named route instead of hardcoded path
        $response = $this->get(route('organiser.dashboard'));

        $response->assertStatus(200)->assertSee('Your Events');
    }

    /** @test */
    public function an_organiser_can_successfully_create_an_event_with_valid_data()
    {
        $organiser = User::factory()->create(['type' => 'organiser']);
        $this->actingAs($organiser);

        $response = $this->post(route('events.store'), [
            'title'       => 'New Event',
            'description' => 'Test description',
            'location'    => 'Test Venue',
            'starts_at'   => now()->addDays(2),
            'capacity'    => 50,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', ['title' => 'New Event']);
    }

    /** @test */
    public function an_organiser_can_successfully_update_an_event_they_own()
    {
        $organiser = User::factory()->create(['type' => 'organiser']);
        $this->actingAs($organiser);

        $event = Event::factory()->create([
            'organiser_id' => $organiser->id,
            'title' => 'Old Title'
        ]);

        $response = $this->put(route('events.update', $event), [
            'title' => 'Updated Title',
            'description' => $event->description,
            'location' => $event->location,
            'starts_at' => $event->starts_at,
            'capacity' => $event->capacity,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', ['title' => 'Updated Title']);
    }

    /** @test */
    public function an_organiser_cannot_update_an_event_created_by_another_organiser()
    {
        $organiser1 = User::factory()->create(['type' => 'organiser']);
        $organiser2 = User::factory()->create(['type' => 'organiser']);

        $event = Event::factory()->create(['organiser_id' => $organiser1->id]);

        $this->actingAs($organiser2);

        $response = $this->put(route('events.update', $event), [
            'title' => 'Illegal Update',
            'description' => $event->description,
            'location' => $event->location,
            'starts_at' => $event->starts_at,
            'capacity' => $event->capacity,
        ]);

        $response->assertStatus(403); // forbidden
        $this->assertDatabaseMissing('events', ['title' => 'Illegal Update']);
    }

    /** @test */
    public function an_organiser_can_delete_an_event_they_own_that_has_no_bookings()
    {
        $organiser = User::factory()->create(['type' => 'organiser']);
        $this->actingAs($organiser);

        $event = Event::factory()->create(['organiser_id' => $organiser->id]);

        $response = $this->delete(route('events.destroy', $event));

        $response->assertRedirect();
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }
}
