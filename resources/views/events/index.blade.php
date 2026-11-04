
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

    <div class="events-grid">

        @foreach ($events as $event)

            <div class="event-card">

                <div class="event-card-top">
                    <span class="event-tag">CAMPUS EVENT</span>
                    <span class="event-icon">★</span>
                </div>

                <div class="event-card-body">

                    <h3>{{ $event['title'] }}</h3>

                    <p class="event-description">
                        {{ $event['description'] }}
                    </p >

                    <div class="event-venue">
                        <span>📍</span>
                        <span>{{ $event['venue'] }}</span>
                    </div>

                    <a href="{{ route('events.show', $event['id']) }}"
                       class="event-button">
                        View Details 
                    </a >

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection
