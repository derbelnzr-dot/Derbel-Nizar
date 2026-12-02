<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->create(['role' => 'admin']));
});

function categoryData(array $overrides = []): array
{
    return array_merge([
        'name' => 'Tutoriels',
        'slug' => 'tutoriels',
    ], $overrides);
}

it('lists the categories with their post count in the back office', function () {
    $category = Category::factory()->create(['name' => 'Laravel avancé']);
    Post::factory(2)->create(['category_id' => $category->id]);

    $this->get(route('admin.categories.index'))
        ->assertOk()
        ->assertSee('Laravel avancé')
        ->assertSeeText('2');
});

it('refuses an empty name and an invalid slug', function () {
    $this->post(route('admin.categories.store'), categoryData(['name' => '', 'slug' => 'Pas Un Slug']))
        ->assertRedirect()
        ->assertSessionHasErrors(['name', 'slug']);

    $this->assertDatabaseMissing('categories', ['slug' => 'tutoriels']);
});

it('displays French validation messages', function () {
    $this->from(route('admin.categories.create'))
        ->followingRedirects()
        ->post(route('admin.categories.store'), categoryData(['name' => '', 'slug' => 'Pas Un Slug']))
        ->assertOk()
        ->assertSee('Le champ nom est obligatoire.')
        ->assertSee('Le format du champ slug est invalide.');
});

it('refuses a slug already used by another category', function () {
    Category::factory()->create(['slug' => 'tutoriels']);

    $this->post(route('admin.categories.store'), categoryData())
        ->assertRedirect()
        ->assertSessionHasErrors('slug');

    expect(Category::count())->toBe(1);
});

it('shows a specific message when a category slug is already used', function () {
    Category::factory()->create(['slug' => 'tutoriels']);

    $this->from(route('admin.categories.create'))
        ->followingRedirects()
        ->post(route('admin.categories.store'), categoryData())
        ->assertOk()
        ->assertSee('Ce slug est déjà utilisé par une autre catégorie.');
});

it('keeps its own slug when a category is updated', function () {
    $category = Category::factory()->create(['slug' => 'tutoriels']);

    $this->put(route('admin.categories.update', $category), categoryData(['name' => 'Tutos']))
        ->assertRedirect(route('admin.categories.index'));

    expect($category->fresh()->slug)->toBe('tutoriels');
});

it('shows a success message after creating a category', function () {
    $this->post(route('admin.categories.store'), categoryData())
        ->assertRedirect(route('admin.categories.index'));

    $this->get(route('admin.categories.index'))
        ->assertOk()
        ->assertSee('Catégorie créée.');
});

it('shows a success message after updating a category', function () {
    $category = Category::factory()->create();

    $this->put(route('admin.categories.update', $category), categoryData(['slug' => $category->slug]))
        ->assertRedirect(route('admin.categories.index'));

    $this->get(route('admin.categories.index'))
        ->assertOk()
        ->assertSee('Catégorie mise à jour.');
});

it('shows a success message after deleting a category without deleting its posts', function () {
    $category = Category::factory()->create();
    $post = Post::factory()->create(['category_id' => $category->id]);

    $this->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'));

    $this->get(route('admin.categories.index'))
        ->assertOk()
        ->assertSee('Catégorie supprimée.');

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'category_id' => null]);
});
