@extends('layouts.app')

@section('title', $event['title'])

@section('content')

    <h2>{{ $event['title'] }}</h2>

    <p>{{ $event['description'] }}</p >

    <p>Venue: {{ $event['venue'] }}</p >

    <h3>Register for this Event</h3>

<form method="POST" action="{{ url('/registrations') }}">
    @csrf

    <input type="hidden" name="event_id" value="{{ $event['id'] }}">

    <p>
        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')
            <span>{{ $message }}</span>
        @enderror
    </p >

    <p>
        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}">
        @error('email')
            <span>{{ $message }}</span>
        @enderror
    </p >

    <p>
        <label>Attendance Mode:</label>
        <select name="attendance_mode">
            <option value="">Select Mode</option>
            <option value="Physical">Physical</option>
            <option value="Online">Online</option>
        </select>
        @error('attendance_mode')
            <span>{{ $message }}</span>
        @enderror
    </p >

    <p>
        <label>
            <input type="checkbox" name="terms" value="1">
            I agree to the terms and conditions.
        </label>
        @error('terms')
            <span>{{ $message }}</span>
        @enderror
    </p >

    <button type="submit">Register Now</button>
</form>

    <a href="{{ url('/') }}">Back to Events</a >

@endsection
