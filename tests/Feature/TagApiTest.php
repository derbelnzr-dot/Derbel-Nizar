<?php

use App\Models\Post;
use App\Models\Tag;

it('lists the tags with their published post count', function () {
    $tag = Tag::factory()->create();
    $publishedPosts = Post::factory()->published()->count(2)->create();
    $publishedPosts->each(fn (Post $post) => $post->tags()->attach($tag));

    $draftPost = Post::factory()->create();
    $draftPost->tags()->attach($tag);

    $this->getJson('/api/tags')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonStructure([
            'data' => ['*' => ['id', 'name', 'slug', 'posts_count']],
        ])
        ->assertJsonPath('data.0.slug', $tag->slug)
        ->assertJsonPath('data.0.posts_count', 2);
});

it('shows a tag with its published post count', function () {
    $tag = Tag::factory()->create();
    $publishedPost = Post::factory()->published()->create();
    $publishedPost->tags()->attach($tag);

    $draftPost = Post::factory()->create();
    $draftPost->tags()->attach($tag);

    $this->getJson('/api/tags/'.$tag->id)
        ->assertOk()
        ->assertJsonStructure([
            'data' => ['id', 'name', 'slug', 'posts_count'],
        ])
        ->assertJsonPath('data.id', $tag->id)
        ->assertJsonPath('data.slug', $tag->slug)
        ->assertJsonPath('data.posts_count', 1);
});

it('filters the posts by tag slug', function () {
    $tag = Tag::factory()->create();
    $taggedPost = Post::factory()->published()->create();
    $taggedPost->tags()->attach($tag);

    Post::factory()->published()->create();

    $this->getJson('/api/posts?tag='.$tag->slug)
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $taggedPost->id);
});

it('returns a JSON 404 for an unknown tag', function () {
    $this->getJson('/api/tags/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
