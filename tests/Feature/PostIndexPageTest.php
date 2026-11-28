<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PostIndexPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_the_landing_page(): void
    {
        $this->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Landing'));
    }

    public function test_posts_index_route_renders_the_posts_index_page(): void
    {
        $this->get('/posts')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Post/Index')
                ->has('posts', 0));
    }

    public function test_index_url_redirects_to_the_posts_index(): void
    {
        $this->get('/index')
            ->assertRedirect('/posts');
    }

    public function test_create_route_renders_the_post_form(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/posts/create')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Post/Create'));
    }

    public function test_guest_is_redirected_to_login_before_accessing_post_creation(): void
    {
        $this->get('/posts/create')
            ->assertRedirectToRoute('login');
    }

    public function test_guest_is_redirected_to_login_before_storing_a_post(): void
    {
        $this->post('/posts', [
            'title' => 'Postingan tamu',
            'content' => 'Konten tamu.',
        ])->assertRedirectToRoute('login');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_edit_route_renders_the_post_form_with_post_data(): void
    {
        $post = Post::create([
            'title' => 'Postingan untuk edit',
            'content' => 'Konten untuk edit.',
        ]);

        $this->actingAs(User::factory()->create())
            ->get("/posts/{$post->id}/edit")
            ->assertInertia(fn (Assert $page) => $page
                ->component('Post/Edit')
                ->where('post.id', $post->id)
                ->where('post.title', 'Postingan untuk edit'));
    }

    public function test_guest_is_redirected_to_login_before_accessing_post_edit(): void
    {
        $post = Post::create([
            'title' => 'Postingan untuk edit',
            'content' => 'Konten untuk edit.',
        ]);

        $this->get("/posts/{$post->id}/edit")
            ->assertRedirectToRoute('login');
    }

    public function test_guest_is_redirected_to_login_before_updating_a_post(): void
    {
        $post = Post::create([
            'title' => 'Postingan asli',
            'content' => 'Konten asli.',
        ]);

        $this->put("/posts/{$post->id}", [
            'title' => 'Postingan baru',
            'content' => 'Konten baru.',
        ])->assertRedirectToRoute('login');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Postingan asli',
            'content' => 'Konten asli.',
        ]);
    }

    public function test_guest_is_redirected_to_login_before_deleting_a_post(): void
    {
        $post = Post::create([
            'title' => 'Postingan untuk dihapus',
            'content' => 'Konten postingan.',
        ]);

        $this->delete("/posts/{$post->id}")
            ->assertRedirectToRoute('login');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_authenticated_user_can_create_a_post(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/posts', [
                'title' => 'Postingan baru',
                'content' => 'Konten postingan baru.',
            ])
            ->assertRedirectToRoute('posts.index');

        $this->assertDatabaseHas('posts', [
            'title' => 'Postingan baru',
            'content' => 'Konten postingan baru.',
        ]);
    }
}
