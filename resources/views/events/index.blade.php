

@extends('layouts.app')

@section('content')

<div class="events-container">

    <div class="events-header">
        <span class="events-label">CAMPUS ACTIVITIES</span>
        <h1>Campus Events Portal</h1>
        <p>Discover exciting events and join our campus community.</p >
    </div>

    <div class="section-heading">
        <h2>Available Events</h2>
        <p>Explore our upcoming campus events.</p >
    </div>

    <a href="{{route('events.create') }}" class="event-button">
        + Create New Event
    </a >

    @if (session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('events.index') }}" class="my-3">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">All Statuses</option>
            @foreach (['draft', 'published', 'cancelled', 'completed'] as $status)
                <option value="{{ $status }}"
                    {{ request('status') == $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="events-grid">

        @forelse ($events as $event)

            <div class="event-card">

                <div class="event-card-top">
                    <span class="event-tag">{{ strtoupper($event->status) }}</span>
                    <span class="event-icon">★</span>
                </div>

                <div class="event-card-body">

                    <h3>{{ $event->title }}</h3>

                    <p class="event-description">
                        {{ $event->description }}
                    </p >

                    <div class="event-venue">
                        <span>📍</span>
                        <span>{{ $event->venue }}</span>
                    </div>

                    <p>Capacity: {{ $event->capacity }}</p >

                    <a href="{{ route('events.show', $event->id) }}"
                       class="event-button">
                        View Details
                    </a >

                    <a href="{{ route('events.edit', $event->id) }}"
                       class="event-button">
                        Edit
                    </a >

                    <form action="{{ route('events.destroy', $event->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this event?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="event-button">
                            Delete
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <p>No events found.</p >

        @endforelse

    </div>

    <div class="mt-4">
        {{ $events->links() }}
    </div>

</div>

@endsection

