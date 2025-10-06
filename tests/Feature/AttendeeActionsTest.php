<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Event;
use App\Models\Booking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendeeActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_successfully_register_as_an_attendee()
    {
        $response = $this->post('/register', [
            'name' => 'Test Attendee',
            'email' => 'attendee@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'type' => 'attendee',
            'consent' => true,
        ]);

        $this->assertDatabaseHas('users', ['email' => 'attendee@test.com', 'type' => 'attendee']);
    }

    public function test_a_registered_attendee_can_log_in_and_log_out()
    {
        $user = User::factory()->create(['type' => 'attendee', 'password' => bcrypt('password123')]);
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'password123']);
        $this->assertAuthenticatedAs($user);

        $this->post('/logout');
        $this->assertGuest();
    }

    public function test_a_logged_in_attendee_can_book_an_available_upcoming_event()
    {
        $this->actingAs(User::factory()->create(['type' => 'attendee']));
        $event = Event::factory()->create(['capacity' => 5, 'starts_at' => now()->addDays(1)]);

        $response = $this->post(route('bookings.store', $event));
        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', ['event_id' => $event->id]);
    }

    public function test_after_booking_an_attendee_can_see_the_event_on_their_bookings_page()
    {
        $user = User::factory()->create(['type' => 'attendee']);
        $this->actingAs($user);

        $event = Event::factory()->create(['capacity' => 5, 'starts_at' => now()->addDays(1)]);
        Booking::create(['event_id' => $event->id, 'user_id' => $user->id]);

        $response = $this->get('/my-bookings');
        $response->assertSee($event->title);
    }

    public function test_an_attendee_cannot_book_the_same_event_more_than_once()
    {
        $user = User::factory()->create(['type' => 'attendee']);
        $this->actingAs($user);

        $event = Event::factory()->create(['capacity' => 5, 'starts_at' => now()->addDays(1)]);
        Booking::create(['event_id' => $event->id, 'user_id' => $user->id]);

        $response = $this->post(route('bookings.store', $event));
        $response->assertSessionHasErrors(['error']);
    }

    public function test_an_attendee_cannot_book_a_full_event()
    {
        $user = User::factory()->create(['type' => 'attendee']);
        $this->actingAs($user);

        $event = Event::factory()->create(['capacity' => 1, 'starts_at' => now()->addDays(1)]);
        Booking::create(['event_id' => $event->id, 'user_id' => User::factory()->create()->id]);

        $response = $this->post(route('bookings.store', $event));
        $response->assertSessionHasErrors(['error']);
    }

    public function test_an_attendee_cannot_see_edit_or_delete_buttons_on_any_event_page()
    {
        $user = User::factory()->create(['type' => 'attendee']);
        $this->actingAs($user);

        $event = Event::factory()->create(['starts_at' => now()->addDays(1)]);
        $response = $this->get(route('events.show', $event));
        $response->assertDontSee('Edit')->assertDontSee('Delete');
    }
}
