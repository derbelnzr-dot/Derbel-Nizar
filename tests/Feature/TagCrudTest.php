<?php

use App\Models\Tag;

beforeEach(function () {
    $this->withoutVite();
    app()->setLocale('fr');
});

function tagData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Laravel',
        'slug' => 'laravel',
    ], $overrides);
}

it('lists the tags in the back office', function () {
    Tag::factory()->create(['name' => 'Performance']);

    $this->get(route('tags.index'))
        ->assertOk()
        ->assertSee('Performance');
});

it('refuses an empty name and an invalid slug', function () {
    $this->post(route('tags.store'), tagData(['name' => '', 'slug' => 'Pas Un Slug']))
        ->assertRedirect()
        ->assertSessionHasErrors(['name', 'slug']);

    $this->assertDatabaseMissing('tags', ['slug' => 'laravel']);
});

it('displays French validation messages', function () {
    $this->from(route('tags.create'))
        ->followingRedirects()
        ->post(route('tags.store'), tagData(['name' => '', 'slug' => 'Pas Un Slug']))
        ->assertOk()
        ->assertSee('Le champ nom est obligatoire.')
        ->assertSee('Le slug ne peut contenir que des minuscules, des chiffres et des tirets.');
});

it('refuses a slug already used by another tag', function () {
    Tag::factory()->create(['slug' => 'laravel']);

    $this->post(route('tags.store'), tagData())
        ->assertRedirect()
        ->assertSessionHasErrors('slug');

    expect(Tag::count())->toBe(1);
});

it('shows a specific message when a tag slug is already used', function () {
    Tag::factory()->create(['slug' => 'laravel']);

    $this->from(route('tags.create'))
        ->followingRedirects()
        ->post(route('tags.store'), tagData())
        ->assertOk()
        ->assertSee('Ce slug est déjà utilisé par un autre tag.');
});

it('keeps its own slug when a tag is updated', function () {
    $tag = Tag::factory()->create(['slug' => 'laravel']);

    $this->put(route('tags.update', $tag), tagData(['name' => 'Framework']))
        ->assertRedirect(route('tags.index'));

    expect($tag->fresh()->slug)->toBe('laravel');
});

it('shows a success message after creating a tag', function () {
    $this->post(route('tags.store'), tagData())
        ->assertRedirect(route('tags.index'));

    $this->get(route('tags.index'))
        ->assertOk()
        ->assertSee('Tag créé.');
});

it('shows a success message after updating a tag', function () {
    $tag = Tag::factory()->create();

    $this->put(route('tags.update', $tag), tagData(['slug' => $tag->slug]))
        ->assertRedirect(route('tags.index'));

    $this->get(route('tags.index'))
        ->assertOk()
        ->assertSee('Tag mis à jour.');
});

it('shows a success message after deleting a tag', function () {
    $tag = Tag::factory()->create();

    $this->delete(route('tags.destroy', $tag))
        ->assertRedirect(route('tags.index'));

    $this->get(route('tags.index'))
        ->assertOk()
        ->assertSee('Tag supprimé.');

    $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
});
