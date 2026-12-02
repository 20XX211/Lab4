<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class EventCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_events_index_and_show_pages_load(): void
    {
        $event = Event::factory()->create(['status' => 'published']);

        $this->get(route('events.index'))->assertStatus(200);
        $this->get(route('events.show', $event))->assertStatus(200);
    }

    public function test_organizer_can_create_update_and_delete_event(): void
    {
        // Create
        $createResponse = $this->post(route('events.store'), [
            'title'       => 'Tech Workshop 2026',
            'description' => 'Learn Laravel and Vue.',
            'starts_at'   => now()->addDays(5)->format('Y-m-d H:i:s'),
            'venue'       => 'Main Hall',
            'capacity'    => 50,
            'status'      => 'published',
        ]);
        $createResponse->assertRedirect();
        $this->assertDatabaseHas('events', ['title' => 'Tech Workshop 2026']);

        $event = Event::where('title', 'Tech Workshop 2026')->first();

        // Update
        $updateResponse = $this->put(route('events.update', $event), [
            'title'       => 'Updated Tech Workshop',
            'description' => 'Updated description.',
            'starts_at'   => now()->addDays(6)->format('Y-m-d H:i:s'),
            'venue'       => 'Room 101',
            'capacity'    => 60,
            'status'      => 'published',
        ]);
        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Updated Tech Workshop']);

        // Delete
        $deleteResponse = $this->delete(route('events.destroy', $event));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_user_can_register_and_duplicates_are_rejected(): void
    {
        $event = Event::factory()->create(['capacity' => 5, 'status' => 'published']);

        $payload = [
            'event_id'        => $event->id,
            'name'            => 'Alice Tan',
            'email'           => 'alice@example.com',
            'attendance_mode' => 'in-person',
            'terms'           => '1',
        ];

        
        $this->post(route('registrations.store'), $payload)->assertSessionHas('success');
        $this->assertDatabaseCount('registrations', 1);

        
        $this->post(route('registrations.store'), $payload)->assertSessionHasErrors();
        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_registration_rejected_when_event_is_full(): void
    {
        $event = Event::factory()->create(['capacity' => 1, 'status' => 'published']);
        Registration::factory()->create(['event_id' => $event->id]);

        $response = $this->post(route('registrations.store'), [
            'event_id'        => $event->id,
            'name'            => 'Bob Lee',
            'email'           => 'bob@example.com',
            'attendance_mode' => 'online',
            'terms'           => '1',
        ]);

        $response->assertSessionHasErrors();
        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_transaction_rolls_back_when_second_operation_fails(): void
    {
        $event = Event::factory()->create(['capacity' => 5, 'status' => 'published']);

        try {
            DB::transaction(function () use ($event) {
                // Step 1: Create registration
                Registration::create([
                    'event_id'        => $event->id,
                    'name'            => 'Charlie Lim',
                    'email'           => 'charlie@example.com',
                    'attendance_mode' => 'in-person',
                ]);

               
                throw new \RuntimeException('Simulated failure on second operation');
            });
        } catch (\RuntimeException $e) {
          
        }

        
        $this->assertDatabaseMissing('registrations', ['email' => 'charlie@example.com']);
    }
}
