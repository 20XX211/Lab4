@extends('layouts.app')

@section('title', 'Available Events')

@section('content')

    <h2>Available Events</h2>

    @foreach ($events as $event)
        <div>
            <h3>{{ $event['title'] }}</h3>

            <p>{{ $event['description'] }}</p >

            <p>Venue: {{ $event['venue'] }}</p >

           <a href="{{ route('events.show', ['event' => $event['id']]) }}">
    View Details
</a >
        </div>

        <hr>
    @endforeach

@endsection