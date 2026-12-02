
@extends('layouts.app')

@section('title', $event->title)

@section('content')

<div class="container mt-5">

    <h2>{{ $event->title }}</h2>

    <p>{{ $event->description }}</p >

    <p><strong>Venue:</strong> {{ $event->venue }}</p >

    <p><strong>Start Date:</strong> {{ $event->starts_at }}</p >

    <p><strong>Capacity:</strong> {{ $event->capacity }}</p >

    <p><strong>Status:</strong> {{ ucfirst($event->status) }}</p >

    <hr>

    <h3>Register for this Event</h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Please check your information and try again.
        </div>
    @endif

    <form method="POST" action="{{ route('registrations.store') }}">
        @csrf

        <input type="hidden" name="event_id" value="{{ $event->id }}">

        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name') }}">
            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email') }}">
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Attendance Mode:</label>
            <select name="attendance_mode" class="form-select">
                <option value="">Select Mode</option>
                <option value="in_person"
                    {{ old('attendance_mode') == 'in_person' ? 'selected' : '' }}>
                    In Person
                </option>
                <option value="online"
                    {{ old('attendance_mode') == 'online' ? 'selected' : '' }}>
                    Online
                </option>
            </select>
            @error('attendance_mode')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Register Now
        </button>
    </form>

    <a href=" 'events.index') }}" class="btn btn-secondary mt-3">
        Back to Events
    </a >

</div>

@endsection
