

@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Event</h2>

    <form method="POST" action="{{ route('events.update', $event) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" 
                   name="title" 
                   class="form-control" 
                   value="{{ old('title', $event->title) }}" 
                   required>
            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Date & Time</label>
            <input type="datetime-local" 
                   name="starts_at" 
                   class="form-control" 
                   value="{{ old('starts_at', $event->starts_at->format('Y-m-d\TH:i')) }}" 
                   required>
            @error('starts_at') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" 
                   name="location" 
                   class="form-control" 
                   value="{{ old('location', $event->location) }}" 
                   required>
            @error('location') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Capacity</label>
            <input type="number" 
                   name="capacity" 
                   class="form-control" 
                   value="{{ old('capacity', $event->capacity) }}" 
                   required>
            @error('capacity') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update Event</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

