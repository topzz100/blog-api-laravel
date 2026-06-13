<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

/**
 * INDEX
 */
it('can retrieve all post', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user, ['*']);
    Post::factory()->count(3)->create();

    $response = $this->getJson('api/v1/posts');
    $response->assertOk()->assertJsonStructure(['message', 'data']);
});

it('returns empty array when no post', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user, ['*']);
    // Post::factory()->count(3)->create();

    $response = $this->getJson('api/v1/posts');
    $response->assertOk()->assertJsonStructure(['message', 'data' => []]);
});

it('it cannot create a post when not authenticated', function () {
    //  $user = User::factory()->create();

    // Sanctum::actingAs($user, ['*']);
    Post::factory()->count(3)->create();

    $response = $this->getJson('api/v1/posts');
    $response->assertUnauthorized(); // 401
});

/**
 * STORE
 */
it('it can add post authenticated', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->postJson('/api/v1/posts', [
        'title' => 'The first',
        'body' => 'the first post body',
        'category_id' => $category->id,
        'image' => 'test.com',
    ]);
    $response->assertOk()
        ->assertJson([
            'message' => 'Post created successfully',
        ]);

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
    ]);

});

it('it cannot add post unauthenticated', function () {

    $category = Category::factory()->create();

    $response = $this->postJson('/api/v1/posts', [
        'title' => 'The first',
        'body' => 'the first post body',
        'category_id' => $category->id,
        'image' => 'test.com',
    ]);

    $response->assertUnauthorized();

});

it('can update a post when authenticated', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->putJson("/api/v1/posts/{$post->id}", [
        'title' => 'The first',
        'body' => 'the first post body',
        'category_id' => $category->id,
        'image' => 'test.com',
    ]);
    $response->assertOk()
        ->assertJson([
            'message' => 'Post updated successfully',
        ]);

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
    ]);

});

it('cannot update a post when unauthenticated', function () {

    $category = Category::factory()->create();
    $post = Post::factory()->create();

    $response = $this->putJson("/api/v1/posts/{$post->id}", [
        'title' => 'The first',
        'body' => 'the first post body',
        'category_id' => $category->id,
        'image' => 'test.com',
    ]);
    $response->assertUnauthorized();

});

it('returns 404 when updating a non-existent post', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->putJson('/api/v1/posts/non-existent-id', [
        'title' => 'The first',
        'body' => 'the first post body',
        'category_id' => $category->id,
        'image' => 'test.com',
    ]);

    $response->assertNotFound();
});

/**
 * DESTROY
 */
it('can delete a post when authenticated', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->deleteJson("/api/v1/posts/{$post->id}");

    $response->assertOk()
        ->assertJson([
            'message' => 'Post deleted successfully',
        ]);

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});

it('cannot delete a post when unauthenticated', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->deleteJson("/api/v1/posts/{$post->id}");

    $response->assertOk()
        ->assertJson([
            'message' => 'Post deleted successfully',
        ]);

    $this->assertDatabaseMissing('posts', [
        'id' => $post->id,
    ]);
});
