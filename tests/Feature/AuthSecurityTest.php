<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_hashes_password_and_creates_student_account(): void
    {
        $this->post('/user/signup', [
            'name' => 'Learner',
            'email' => 'learner@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/user/dashboard');

        $user = User::where('email', 'learner@example.com')->firstOrFail();

        $this->assertSame(User::ROLE_STUDENT, $user->role);
        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_fails_login(): void
    {
        $this->studentUser([
            'email' => 'learner@example.com',
            'password' => 'correct-password',
        ]);

        $this->post('/user/login', [
            'email' => 'learner@example.com',
            'password' => 'wrong-password',
        ])
            ->assertSessionHasErrors('email')
            ->assertRedirect('/');

        $this->assertGuest();
    }

    public function test_role_middleware_blocks_cross_area_access(): void
    {
        $this->actingAsStudent();
        $this->get('/admin/dashboard')->assertForbidden();

        auth()->logout();

        $this->actingAsAdmin();
        $this->get('/user/dashboard')->assertForbidden();
    }

    public function test_guests_are_redirected_to_area_login_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/user/dashboard')->assertRedirect('/user/login');
    }

    public function test_logout_clears_authenticated_session(): void
    {
        $this->actingAsStudent();

        $this->post('/user/logout')
            ->assertRedirect('/user/login')
            ->assertSessionHas('success', 'You have been logged out.');

        $this->assertGuest();
    }

    public function test_admin_logout_removes_dashboard_access_and_public_nav_link(): void
    {
        $this->actingAsAdmin([
            'email' => 'admin@example.com',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('/admin/dashboard', false);

        $this->post('/admin/logout')
            ->assertRedirect('/admin/login')
            ->assertSessionHas('success', 'You have been logged out.');

        $this->assertGuest();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('/admin/dashboard', false);

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }
}
