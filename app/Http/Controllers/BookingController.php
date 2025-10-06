<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function store(Event $event)
    {
        // Only attendees can book
        if (Auth::user()->type !== 'attendee') {
            return back()->withErrors(['error' => 'Only attendees can book events.']);
        }

        // Prevent booking if the event is already full
        if ($event->bookings()->count() >= $event->capacity) {
            return back()->withErrors(['error' => 'This event is fully booked.']);
        }

        // Prevent duplicate bookings
        if ($event->bookings()->where('user_id', Auth::id())->exists()) {
            return back()->withErrors(['error' => 'You have already booked this event.']);
        }

        // Create a new booking
        $event->bookings()->create([
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'You have successfully booked this event!');
    }
    // Show the bookings for the attendee
    public function myBookings()
{
    $bookings = Booking::with('event')
        ->where('user_id', Auth::id())
        ->get();

    return view('bookings.attendeeBookings', compact('bookings'));
}
public function joinWaitlist(Event $event)
{
    if ($event->bookings()->count() < $event->capacity) {
        return back()->withErrors(['error' => 'This event still has available spots, please book directly.']);
    }

    $alreadyWaiting = $event->waitlist()->where('user_id', Auth::id())->exists();
    if ($alreadyWaiting) {
        return back()->withErrors(['error' => 'You are already on the waitlist for this event.']);
    }

    $event->waitlist()->create([
        'user_id' => Auth::id(),
    ]);

    return back()->with('success', 'You have been added to the waitlist.');
}

public function leaveWaitlist(Event $event)
{
    $event->waitlist()->where('user_id', Auth::id())->delete();

    return back()->with('success', 'You have left the waitlist for this event.');
}

public function myWaitlists()
{
    $waitlists = Auth::user()->waitlists()->with('event')->get();

    return view('bookings.waitlists', compact('waitlists'));
}

public function organiserWaitlist(Event $event)
{
    //  Only the organiser of this event can view
    if ($event->organiser_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    // Load waitlist with user details
    $waitlist = $event->waitlist()->with('user')->get();

    return view('organiser.waitlist', compact('event', 'waitlist'));
}


}
