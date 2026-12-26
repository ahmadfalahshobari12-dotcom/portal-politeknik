<?php

namespace Tests\Feature;

use App\Models\Internship;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/users')->assertRedirect(route('admin.login'));
    }

    public function test_login_page_shows_csrf_token_and_remember_option(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk Panel Admin')
            ->assertSee('name="_token"', false)
            ->assertSee('name="remember"', false)
            ->assertSee('Ingat saya');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Pengujian',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Admin Pengujian');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_remember_me_option_sets_remember_cookie(): void
    {
        $editor = User::factory()->editor()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => $editor->email,
            'password' => 'rahasia123',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertCookie(Auth::guard('web')->getRecallerName());
        $this->assertAuthenticatedAs($editor);
    }

    public function test_wrong_credentials_are_rejected(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password-salah',
        ])->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_rate_limiting_blocks_after_five_attempts(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from('/admin/login')->post('/admin/login', [
                'email' => $admin->email,
                'password' => 'password-salah',
            ])->assertRedirect('/admin/login');
        }

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password-salah',
        ])->assertStatus(429);

        $this->assertGuest();
    }

    public function test_admin_can_access_all_admin_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $routes = [
            '/admin',
            '/admin/users',
            '/admin/pages',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/hero-slides',
            '/admin/testimonials',
            '/admin/site-links',
            '/admin/posts',
            '/admin/partners',
            '/admin/internships',
        ];

        foreach ($routes as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_editor_is_forbidden_from_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor);

        $adminOnlyRoutes = [
            '/admin/users',
            '/admin/pages',
            '/admin/study-programs',
            '/admin/facilities',
            '/admin/hero-slides',
            '/admin/testimonials',
            '/admin/site-links',
        ];

        foreach ($adminOnlyRoutes as $route) {
            $this->get($route)->assertForbidden();
        }
    }

    public function test_editor_can_access_content_management_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor);

        foreach (['/admin', '/admin/posts', '/admin/partners', '/admin/internships'] as $route) {
            $this->get($route)->assertOk();
        }
    }

    public function test_policies_enforce_role_permissions(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->editor()->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Internship::class));
        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Post::class));
        $this->assertTrue(Gate::forUser($editor)->allows('viewAny', Internship::class));
        $this->assertFalse(Gate::forUser($editor)->allows('viewAny', User::class));
    }
}
