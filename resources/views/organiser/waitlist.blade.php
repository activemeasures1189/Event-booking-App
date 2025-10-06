@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Waitlist for: {{ $event->title }}</h2>

    @if($waitlist->isEmpty())
        <p>No attendees are currently on the waitlist for this event.</p>
    @else
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Attendee Name</th>
                    <th>Email</th>
                    <th>Joined At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($waitlist as $entry)
                    <tr>
                        <td>{{ $entry->user->name }}</td>
                        <td>{{ $entry->user->email }}</td>
                        <td>{{ $entry->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
