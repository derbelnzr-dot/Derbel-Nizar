<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

it('redirects guests from protected post routes', function () {
    $post = Post::factory()->create();

    $this->get(route('posts.create'))->assertRedirect(route('login'));
    $this->post(route('posts.store'))->assertRedirect(route('login'));
    $this->get(route('posts.edit', $post))->assertRedirect(route('login'));
});

it('allows an author to update own post and forbids others', function () {
    $author = User::factory()->create();
    $other = User::factory()->create();
    $post = Post::factory()->for($author)->create([
        'slug' => 'mon-article',
        'body' => 'Contenu assez long pour passer la validation.',
    ]);

    $this->actingAs($author)
        ->put(route('posts.update', $post), [
            'title' => 'Titre modifie',
            'slug' => 'mon-article',
            'body' => 'Contenu assez long pour passer la validation.',
            'is_published' => '0',
        ])
        ->assertRedirect(route('posts.show', $post));

    $this->actingAs($other)
        ->put(route('posts.update', $post), [
            'title' => 'Hack',
            'slug' => 'mon-article',
            'body' => 'Contenu assez long pour passer la validation.',
            'is_published' => '0',
        ])
        ->assertForbidden();
});

it('allows an admin to update any post', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $post = Post::factory()->for(User::factory())->create([
        'slug' => 'article-admin',
        'body' => 'Contenu assez long pour passer la validation.',
    ]);

    $this->actingAs($admin)
        ->put(route('posts.update', $post), [
            'title' => 'Mis a jour par admin',
            'slug' => 'article-admin',
            'body' => 'Contenu assez long pour passer la validation.',
            'is_published' => '0',
        ])
        ->assertRedirect(route('posts.show', $post));
});

it('restricts category management to admins', function () {
    $author = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($author)
        ->get(route('admin.categories.index'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->get(route('admin.categories.index'))
        ->assertOk();
});

it('attaches the authenticated user when creating a post', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $tag = Tag::factory()->create();

    $this->actingAs($user)
        ->post(route('posts.store'), [
            'title' => 'Mon article',
            'slug' => 'mon-article',
            'body' => 'Contenu assez long pour passer la validation.',
            'category_id' => $category->id,
            'tags' => [$tag->id],
            'is_published' => '0',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('posts', [
        'slug' => 'mon-article',
        'user_id' => $user->id,
    ]);
});
