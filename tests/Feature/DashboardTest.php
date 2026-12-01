<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get('/dashboard')
            ->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('All Submissions');
    }

    public function test_guest_is_redirected_to_login_from_blogs_dashboard(): void
    {
        $this->get('/blogs')
            ->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_blogs_dashboard_even_when_empty(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/blogs')
            ->assertOk()
            ->assertSee('All blog posts');

        \App\Models\Blog::query()->delete();

        $this->actingAs($user)
            ->get('/blogs')
            ->assertOk()
            ->assertSee('No blog posts found.');
    }
}
