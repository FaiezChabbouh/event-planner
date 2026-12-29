<?php

namespace Tests\Feature;
use App\Models\{User, Event};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email): User
    {
        return User::create(['name' => 'T', 'email' => $email, 'password' => 'password']);
    }
    public function test_capacity_and_duplicates_are_enforced(): void
    {
        $this->seed();
        $event = Event::first();
        $event->update(['capacity' => 1]);
        $a = $this->user('a@test.com');
        $this->actingAs($a)->post("/events/{$event->id}/register");
        $this->actingAs($a)->post("/events/{$event->id}/register");
        $this->actingAs($this->user('b@test.com'))->post("/events/{$event->id}/register");
        $this->assertDatabaseCount('registrations', 1);
    }
    public function test_user_cannot_access_admin(): void
    {
        $this->actingAs($this->user('c@test.com'))->get('/admin/categories')->assertForbidden();
    }
}
