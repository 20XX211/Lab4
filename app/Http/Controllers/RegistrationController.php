<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function store(StoreRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
           
            DB::transaction(function () use ($data) {
                $event = Event::where('id', $data['event_id'])->lockForUpdate()->firstOrFail();

                
                $exists = Registration::where('event_id', $event->id)
                    ->where('email', $data['email'])
                    ->exists();

                if ($exists) {
                    throw new \Exception('You have already registered for this event.');
                }

                // Check if event capacity is full
                if ($event->registrations()->count() >= $event->capacity) {
                    throw new \Exception('This event has reached its maximum capacity.');
                }

                
                Registration::create($data);

                $event->touch();
            });

            return back()->with('success', 'Registration successful!');

        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
