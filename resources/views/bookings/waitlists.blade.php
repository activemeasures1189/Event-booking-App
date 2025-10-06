@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>My Waitlists</h2>

    @if($waitlists->isEmpty())
        <p>You are not on any waitlists.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Event Title</th>
                    <th>Date</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($waitlists as $waitlist)
                    <tr>
                        <td>{{ $waitlist->event->title }}</td>
                        <td>{{ $waitlist->event->starts_at->format('d M Y, H:i') }}</td>
                        <td>{{ $waitlist->event->location }}</td>
                        <td>
                            <form method="POST" action="{{ route('waitlist.leave', $waitlist->event) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Leave Waitlist</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
