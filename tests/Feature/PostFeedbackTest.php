<?php

use App\Models\Post;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->create());
});

function feedbackPostData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Article de test',
        'slug' => 'article-de-test',
        'excerpt' => 'Un extrait court.',
        'body' => 'Contenu assez long pour passer la validation.',
        'is_published' => '0',
    ], $overrides);
}

it('shows a success message after creating a post', function () {
    $this->post(route('posts.store'), feedbackPostData())
        ->assertRedirect();

    $post = Post::where('slug', 'article-de-test')->firstOrFail();

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee('Article créé.');
});

it('shows a success message after updating a post', function () {
    $post = Post::factory()->for(auth()->user())->create();

    $this->put(route('posts.update', $post), feedbackPostData(['slug' => $post->slug]))
        ->assertRedirect(route('posts.show', $post));

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee('Article mis à jour.');
});

it('shows a success message after deleting a post', function () {
    $post = Post::factory()->for(auth()->user())->create();

    $this->delete(route('posts.destroy', $post))
        ->assertRedirect(route('posts.index'));

    $this->get(route('posts.index'))
        ->assertOk()
        ->assertSee('Article supprimé.');
});

it('shows a success message after changing publication', function () {
    $post = Post::factory()->for(auth()->user())->create();

    $this->patch(route('posts.publication', $post))
        ->assertRedirect(route('posts.show', $post));

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee('Article publié.');
});

it('shows the read-only banner on the home page when the site is read only', function () {
    config()->set('site.read_only', true);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Site en lecture seule');
});

it('shows a published post but not a draft on the article introuvable page', function () {
    Post::factory()->published()->create(['title' => 'Article publie recent']);
    Post::factory()->create(['title' => 'Brouillon a ne pas afficher']);

    $this->get('/posts/999')
        ->assertNotFound()
        ->assertSee('Article publie recent')
        ->assertDontSee('Brouillon a ne pas afficher');
});
