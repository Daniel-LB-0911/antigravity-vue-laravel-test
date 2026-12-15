<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login_when_visiting_admin_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_unauthenticated_api_request_returns_json_401_instead_of_redirect(): void
    {
        $response = $this->get('/api/user');

        $response->assertStatus(401);
        $response->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_admin_can_login_view_users_and_logout(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $olderUser = User::create([
            'name' => 'Older User',
            'email' => 'older@example.com',
            'password' => Hash::make('password'),
        ]);
        $olderUser->forceFill(['created_at' => now()->subDay()])->save();

        $newerUser = User::create([
            'name' => 'Newer User',
            'email' => 'newer@example.com',
            'password' => Hash::make('password'),
        ]);

        $loginPageResponse = $this->get('/admin/login');
        $loginPageResponse->assertStatus(200);
        $loginPageResponse->assertSee('後台管理員登入');

        $loginResponse = $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');

        $dashboardResponse = $this->get('/admin');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSeeInOrder([
            $newerUser->name,
            $newerUser->email,
            $olderUser->name,
            $olderUser->email,
        ]);
        $dashboardResponse->assertSee($admin->name);

        // Authenticated admin visiting /admin/login is redirected to /admin
        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));

        $logoutResponse = $this->post('/admin/logout');
        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_admin_login_fails_with_invalid_credentials(): void
    {
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->from('/admin/login')->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    public function test_frontend_user_cannot_access_admin_dashboard(): void
    {
        $user = User::create([
            'name' => 'Frontend User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($user, 'web')->get('/admin');

        $response->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }
}
