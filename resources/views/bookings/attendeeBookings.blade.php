@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>My Booked Events</h2>

    @if($bookings->isEmpty())
        <p>You haven’t booked any events yet.</p>
    @else
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>
                            <a href="{{ route('events.show', $booking->event) }}">
                                {{ $booking->event->title }}
                            </a>
                        </td>
                        <td>{{ $booking->event->starts_at->format('d M Y') }}</td>
                        <td>{{ $booking->event->starts_at->format('H:i') }}</td>
                        <td>{{ $booking->event->location }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
