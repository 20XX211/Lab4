<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    public function index()
    {
        $events = [
            [
                'id' => 1,
                'title' => 'Campus Sports Day',
                'description' => 'A fun sports event for students.',
                'venue' => 'University Sports Centre',
            ],
            [
                'id' => 2,
                'title' => 'Technology Workshop',
                'description' => 'Learn about new technology.',
                'venue' => 'Computer Laboratory',
            ],
        ];

        return view('events.index', compact('events'));
    }

    public function show($event)
    {
        $events = [
            1 => [
                'id' => 1,
                'title' => 'Campus Sports Day',
                'description' => 'A fun sports event for students.',
                'venue' => 'University Sports Centre',
            ],
            2 => [
                'id' => 2,
                'title' => 'Technology Workshop',
                'description' => 'Learn about new technology.',
                'venue' => 'Computer Laboratory',
            ],
        ];

        if (!isset($events[$event])) {
            abort(404);
        }

        return view('events.show', [
            'event' => $events[$event]
        ]);
    }
}