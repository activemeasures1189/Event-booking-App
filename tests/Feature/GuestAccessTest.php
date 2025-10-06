<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Event;

class GuestAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_guest_can_view_the_paginated_list_of_upcoming_events()
    {
        $events = Event::factory()->count(3)->create();

        $response = $this->get('/');

        $response->assertStatus(200);

        foreach ($events as $event) {
            $response->assertSee($event->title);
        }
    }

    /** @test */
    public function a_guest_can_view_a_specific_event_details_page()
    {
        $event = Event::factory()->create();

        $response = $this->get('/events/' . $event->id);

        $response->assertStatus(200);
        $response->assertSee($event->title);
        $response->assertSee($event->description);
    }

    /** @test */
    public function a_guest_cannot_see_action_buttons_on_event_details_page()
    {
        $event = Event::factory()->create();

        $response = $this->get('/events/' . $event->id);

        $response->assertStatus(200);

        // Should not see booking or edit buttons
        $response->assertDontSee('Book Now');
        $response->assertDontSee('Edit Event');
        $response->assertDontSee('Delete Event');
    }
}
