<?php

use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->create(['role' => 'admin']));
});

function tagData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laravel',
        'slug' => 'laravel',
    ], $overrides);
}

it('lists the tags with their post count in the back office', function () {
    $tag = Tag::factory()->create(['name' => 'Performance']);
    Post::factory(2)->create()->each(fn (Post $post) => $post->tags()->attach($tag));

    $this->get(route('admin.tags.index'))
        ->assertOk()
        ->assertSee('Performance')
        ->assertSeeText('2');
});

it('refuses an empty name and an invalid slug', function () {
    $this->post(route('admin.tags.store'), tagData(['name' => '', 'slug' => 'Pas Un Slug']))
        ->assertRedirect()
        ->assertSessionHasErrors(['name', 'slug']);

    $this->assertDatabaseMissing('tags', ['slug' => 'laravel']);
});

it('displays French validation messages', function () {
    $this->from(route('admin.tags.create'))
        ->followingRedirects()
        ->post(route('admin.tags.store'), tagData(['name' => '', 'slug' => 'Pas Un Slug']))
        ->assertOk()
        ->assertSee('Le champ nom est obligatoire.')
        ->assertSee('Le slug ne peut contenir que des minuscules, des chiffres et des tirets.');
});

it('refuses a slug already used by another tag', function () {
    Tag::factory()->create(['slug' => 'laravel']);

    $this->post(route('admin.tags.store'), tagData())
        ->assertRedirect()
        ->assertSessionHasErrors('slug');

    expect(Tag::count())->toBe(1);
});

it('shows a specific message when a tag slug is already used', function () {
    Tag::factory()->create(['slug' => 'laravel']);

    $this->from(route('admin.tags.create'))
        ->followingRedirects()
        ->post(route('admin.tags.store'), tagData())
        ->assertOk()
        ->assertSee('Ce slug est déjà utilisé par un autre tag.');
});

it('keeps its own slug when a tag is updated', function () {
    $tag = Tag::factory()->create(['slug' => 'laravel']);

    $this->put(route('admin.tags.update', $tag), tagData(['name' => 'Framework']))
        ->assertRedirect(route('admin.tags.index'));

    expect($tag->fresh()->slug)->toBe('laravel');
});

it('detaches a deleted tag from its posts', function () {
    $tag = Tag::factory()->create();
    $post = Post::factory()->published()->create();
    $post->tags()->attach($tag);

    $this->delete(route('admin.tags.destroy', $tag))
        ->assertRedirect(route('admin.tags.index'));

    expect($post->fresh()->tags()->count())->toBe(0);
    $this->assertDatabaseHas('posts', ['id' => $post->id]);
});

it('shows a success message after creating a tag', function () {
    $this->post(route('admin.tags.store'), tagData())
        ->assertRedirect(route('admin.tags.index'));

    $this->get(route('admin.tags.index'))
        ->assertOk()
        ->assertSee('Tag créé.');
});

it('shows a success message after updating a tag', function () {
    $tag = Tag::factory()->create();

    $this->put(route('admin.tags.update', $tag), tagData(['slug' => $tag->slug]))
        ->assertRedirect(route('admin.tags.index'));

    $this->get(route('admin.tags.index'))
        ->assertOk()
        ->assertSee('Tag mis à jour.');
});

it('shows a success message after deleting a tag', function () {
    $tag = Tag::factory()->create();

    $this->delete(route('admin.tags.destroy', $tag))
        ->assertRedirect(route('admin.tags.index'));

    $this->get(route('admin.tags.index'))
        ->assertOk()
        ->assertSee('Tag supprimé.');

    $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
});
