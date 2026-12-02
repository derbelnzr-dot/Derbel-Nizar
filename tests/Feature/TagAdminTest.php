<?php

use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->create(['role' => 'admin']));
});

it('creates a tag with a success message', function () {
    $this->post(route('admin.tags.store'), ['name' => 'Laravel', 'slug' => 'laravel'])
        ->assertRedirect(route('admin.tags.index'))
        ->assertSessionHas('success', 'Tag créé.');

    $this->assertDatabaseHas('tags', ['name' => 'Laravel', 'slug' => 'laravel']);
});

it('rejects an empty form with French required messages', function () {
    $this->post(route('admin.tags.store'), ['name' => '', 'slug' => ''])
        ->assertRedirect()
        ->assertSessionHasErrors([
            'name' => 'Le champ nom est obligatoire.',
            'slug' => 'Le champ slug est obligatoire.',
        ]);

    expect(Tag::count())->toBe(0);
});

it('refuses a slug already used by another tag with a tag-specific message', function () {
    Tag::factory()->create(['slug' => 'laravel']);

    $this->post(route('admin.tags.store'), ['name' => 'Doublon', 'slug' => 'laravel'])
        ->assertRedirect()
        ->assertSessionHasErrors(['slug' => 'Ce slug est déjà utilisé par un autre tag.']);

    expect(Tag::count())->toBe(1);
});

it('blocks tag creation when the site is read only', function () {
    config()->set('site.read_only', true);

    $this->post(route('admin.tags.store'), ['name' => 'Laravel', 'slug' => 'laravel'])
        ->assertStatus(503)
        ->assertSee('Le site est en lecture seule.');

    expect(Tag::count())->toBe(0);
});

it('still lists tags when the site is read only', function () {
    config()->set('site.read_only', true);
    Tag::factory()->create(['name' => 'Performance']);

    $this->get(route('admin.tags.index'))
        ->assertOk()
        ->assertSee('Performance')
        ->assertSee('Site en lecture seule');
});
