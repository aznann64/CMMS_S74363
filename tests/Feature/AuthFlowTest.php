<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_register_creates_viewer_and_logs_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Cadet Aiman',
            'email' => 'aiman@example.test',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'aiman@example.test',
            'role' => 'Viewer',
        ]);
    }

    public function test_login_and_logout_flow(): void
    {
        User::create([
            'name' => 'Chief Eng. Harith',
            'email' => 'chief@test.local',
            'password' => Hash::make('DemoPass123!'),
            'role' => 'Chief Engineer',
        ]);

        $this->post('/login', [
            'email' => 'chief@test.local',
            'password' => 'DemoPass123!',
        ])->assertRedirect('/');

        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_viewer_gets_403_on_write_routes(): void
    {
        $viewer = User::create([
            'name' => 'Viewer Amir',
            'email' => 'viewer@test.local',
            'password' => Hash::make('DemoPass123!'),
            'role' => 'Viewer',
        ]);

        $this->actingAs($viewer)
            ->post('/spares/issue', [])
            ->assertStatus(403);
    }
}
