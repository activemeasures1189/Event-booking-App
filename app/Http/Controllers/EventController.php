<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        // Only future events
        $events = Event::where('starts_at', '>', now())
            ->orderBy('starts_at')
            ->paginate(8); // 8 per page

        return view('landing', compact('events'));
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }
    protected function validateEvent(Request $request)
{
    return $request->validate([
        'title' => 'required|string|max:100',
        'description' => 'nullable|string',
        'starts_at' => 'required|date|after:now',
        'location' => 'required|string|max:255',
        'capacity' => 'required|integer|min:1|max:1000',
    ]);
}
public function create()
{
    // Show form
    // return view('events.create');
    //dd("DEBUG: Inside create method", auth()->user()->type);
    if (auth()->user()->type !== 'organiser') {
        abort(403, 'Only organisers can create events.');
    }
    return view('events.create');
}

public function store(Request $request)
{
    $data = $this->validateEvent($request);

    // Attach organiser_id
    $data['organiser_id'] = Auth::id();

    Event::create($data);

    return redirect()->route('home')->with('success', 'Event created successfully!');
}
public function edit(Event $event)
{
    // Ensure logged-in user owns this event
    if ($event->organiser_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    return view('events.edit', compact('event'));
}

public function update(Request $request, Event $event)
{
    if ($event->organiser_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    $data = $this->validateEvent($request);
    $event->update($data);

    return redirect()->route('events.show', $event)->with('success', 'Event updated successfully!');
}
public function destroy(Event $event)
{
    if ($event->organiser_id !== Auth::id()) {
        abort(403, 'Unauthorized action.');
    }

    if ($event->bookings()->count() > 0) {
        return back()->with('error', 'Cannot delete event with existing bookings.');
    }

    $event->delete();

    return redirect()->route('home')->with('success', 'Event deleted successfully!');
}
// Method for RAW SQL - organiser dashboard
public function Dashboard()
{
    $organiserId = auth()->id();

    $events = DB::select("
        SELECT e.id, e.title, e.starts_at, e.capacity,
               COUNT(b.id) AS total_bookings,
               (e.capacity - COUNT(b.id)) AS remaining_spots
        FROM events e
        LEFT JOIN bookings b ON e.id = b.event_id
        WHERE e.organiser_id = ?
        GROUP BY e.id, e.title, e.starts_at, e.capacity
        ORDER BY e.starts_at ASC
    ", [$organiserId]);

    return view('organiser.OrgDash', compact('events'));
}


}
