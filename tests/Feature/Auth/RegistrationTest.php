<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'patient',
        ]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_register_as_a_doctor(): void
    {
        $response = $this->post('/register', [
            'name' => 'Doctor User',
            'email' => 'doctor@example.com',
            'role' => 'doctor',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'doctor@example.com',
            'role' => 'doctor',
        ]);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_cannot_register_as_an_administrator(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'admin@example.com']);
    }
}
