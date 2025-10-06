@extends('layouts.app')

@section('content')
<div class="container mt-5">

  {{-- Flash messages --}}
  @if(session('success'))
      <div class="alert alert-success">
          {{ session('success') }}
      </div>
  @endif

  @if(session('error'))
      <div class="alert alert-danger">
          {{ session('error') }}
      </div>
  @endif

  <div class="card">
    <div class="card-body">
      <!-- Event Details -->
      <h2 class="card-title">{{ $event->title }}</h2>
      <p class="card-text">{{ $event->description }}</p>
      <p><strong>Date & Time:</strong> {{ $event->starts_at->format('d M Y, H:i') }}</p>
      <p><strong>Location:</strong> {{ $event->location }}</p>
      <p><strong>Capacity:</strong> {{ $event->capacity }}</p>
      <p><strong>Remaining:</strong> {{ $event->spotsRemaining() }}</p>
    </div>
  </div>

  <!-- Authorise actions -->
  <div class="mt-3">
    @auth
        {{-- Attendee booking --}}
        @if(auth()->user()->type === 'attendee' && $event->isUpcoming())
            @php
                $alreadyBooked = $event->bookings()->where('user_id', auth()->id())->exists();
                $onWaitlist = $event->waitlists()->where('user_id', auth()->id())->exists();
            @endphp

            {{-- Case 1: Already booked --}}
            @if($alreadyBooked)
                <button class="btn btn-secondary" disabled>You have already booked this event</button>

            {{-- Case 2: Spots available --}}
            @elseif($event->spotsRemaining() > 0)
                <form method="POST" action="{{ route('bookings.store', $event) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">Book Now</button>
                </form>

            {{-- Case 3: Event full but attendee is already on waitlist --}}
            @elseif($onWaitlist)
                <button class="btn btn-warning" disabled>You are on the waitlist</button>
                <form method="POST" action="{{ route('waitlist.leave', $event) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Leave Waitlist</button>
                </form>

            {{-- Case 4: Event full and attendee not on waitlist --}}
            @else
                <form method="POST" action="{{ route('waitlist.join', $event) }}">
                    @csrf
                    <button type="submit" class="btn btn-warning">Join Waitlist</button>
                </form>
            @endif
        @endif

        {{-- Organiser edit/delete --}}
        @if(auth()->user()->type === 'organiser' && auth()->id() === $event->organiser_id)
            <a href="{{ route('events.edit', $event) }}" class="btn btn-primary me-2">Edit</a>

            <form method="POST" action="{{ route('events.destroy', $event) }}" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        @endif
    @endauth
  </div>
</div>
@endsection
