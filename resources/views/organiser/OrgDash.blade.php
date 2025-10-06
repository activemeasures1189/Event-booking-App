@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>My Events Dashboard</h2>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>Event Title</th>
                <th>Date & Time</th>
                <th>Total Capacity</th>
                <th>Current Bookings</th>
                <th>Remaining Spots</th>
                <th>Waitlist Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($events as $event)
                <tr>
                    <td>{{ $event->title }}</td>
                    <!-- Parse date/time -->
                    <td>{{ \Carbon\Carbon::parse($event->starts_at)->format('d M Y, H:i') }}</td>
                    <td>{{ $event->capacity }}</td>
                    <td>{{ $event->total_bookings }}</td>
                    <td>{{ $event->remaining_spots }}</td>
                    <td>{{ $event->waitlist_count ?? 0 }}</td>
                    <td>
                        <!-- View Waitlist button -->
                        <a href="{{ route('organiser.waitlist', $event->id) }}" class="btn btn-sm btn-info">
                            View Waitlist
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No events found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
