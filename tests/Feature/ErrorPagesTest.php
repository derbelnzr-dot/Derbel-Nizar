<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->create(['role' => 'admin']));
});

it('renders the generic 404 page in the site layout', function () {
    $this->get('/page-inexistante')
        ->assertNotFound()
        ->assertSee('Page introuvable')
        ->assertSee('Mini-CMS - Atelier Framework Côté Serveur');
});

it('renders a helpful category introuvable page with available categories', function () {
    $category = Category::factory()->create(['name' => 'Laravel avancé']);

    $this->get('/posts/categorie/inconnue')
        ->assertNotFound()
        ->assertSee('Catégorie introuvable')
        ->assertSee('Laravel avancé')
        ->assertSee(route('posts.category', $category))
        ->assertSee('Mini-CMS - Atelier Framework Côté Serveur');

    $this->getJson('/posts/categorie/inconnue')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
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
        ->assertSee('Service momentanément indisponible')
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
