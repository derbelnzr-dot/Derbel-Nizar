<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;

beforeEach(function () {
    $this->withoutVite();
    app()->setLocale('fr');
});

it('renders the generic 404 page in the site layout', function () {
    $this->get('/page-inexistante')
        ->assertNotFound()
        ->assertSee('Page introuvable')
        ->assertSee('Mini-CMS - Atelier Framework Côté Serveur');
});

it('keeps the custom article introuvable page in the site layout', function () {
    $this->get('/posts/999')
        ->assertNotFound()
        ->assertSee('Article introuvable')
        ->assertSee('Mini-CMS - Atelier Framework Côté Serveur');
});

it('renders the 503 page in the site layout when the site is read only', function () {
    config()->set('site.read_only', true);

    $this->patch(route('posts.publication', Post::factory()->create()))
        ->assertStatus(503)
        ->assertSee('Site indisponible')
        ->assertSee('Le site est en lecture seule.')
        ->assertSee('Mini-CMS - Atelier Framework Côté Serveur');
});

it('blocks category creation when the site is read only', function () {
    config()->set('site.read_only', true);

    $this->post(route('admin.categories.store'), ['name' => 'Tutoriels', 'slug' => 'tutoriels'])
        ->assertStatus(503);

    expect(Category::count())->toBe(0);
});

it('blocks tag creation when the site is read only', function () {
    config()->set('site.read_only', true);

    $this->post(route('admin.tags.store'), ['name' => 'Laravel', 'slug' => 'laravel'])
        ->assertStatus(503);

    expect(Tag::count())->toBe(0);
});
