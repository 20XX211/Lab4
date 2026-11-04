@extends('layouts.app')

@section('title', 'Registration Successful')

@section('content')

    <h2>Registration Successful!</h2>

    <p>Thank you for registering for the event.</p >

    <p><strong>Name:</strong> {{ $registration['name'] }}</p >

    <p><strong>Email:</strong> {{ $registration['email'] }}</p >

    <p><strong>Event ID:</strong> {{ $registration['event_id'] }}</p >

    <p><strong>Attendance Mode:</strong> {{ $registration['attendance_mode'] }}</p >

    <a href="{{ url('/') }}">Back to Events</a >

@endsection