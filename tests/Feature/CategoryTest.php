<?php

use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function actingUser()
{
    $user = User::factory()->create();
    //return test()->actingAs($user, 'sanctum');
    return Sanctum::actingAs($user);
}

/**
 * INDEX
 */
it('can retrieve all categories', function () {
    Category::factory()->count(3)->create();

    $response = $this->getJson('/api/v1/categories');

    $response->assertOk()
        ->assertJsonStructure([
            'message',
            'data',
        ])
        ->assertJsonCount(3, 'data');
});

it('returns empty array when no categories exist', function () {
    $response = $this->getJson('/api/v1/categories');

    $response->assertOk()
        ->assertJson([
            'data' => [],
        ]);
});

/**
 * SHOW
 */
it('can retrieve a single category', function () {
    $category = Category::factory()->create();

    $response = $this->getJson("/api/v1/categories/{$category->id}");

    $response->assertOk()
        ->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'name',
                'slug',
                'description',
            ],
        ]);
});

it('returns 404 for a non-existent category', function () {
    $response = $this->getJson('/api/v1/categories/non-existent-id');

    $response->assertNotFound();
});

/**
 * STORE
 */
it('can create a category when authenticated', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->postJson('/api/v1/categories', [
        'name' => 'Technology',
        'description' => 'Tech related posts',
    ]);

    $response->assertCreated()
        ->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'name',
                'slug',
                'description',
            ],
        ]);

    $this->assertDatabaseHas('categories', [
        'slug' => 'technology',
    ]);
});

it('cannot create a category when unauthenticated', function () {
    $response = $this->postJson('/api/v1/categories', [
        'name' => 'Technology',
        'description' => 'Tech related posts',
    ]);

    $response->assertUnauthorized(); // 401
});

it('cannot create a category with missing name', function () {
       $user = User::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->postJson('/api/v1/categories', [
        'description' => 'No name provided',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});

/**
 * UPDATE
 */
it('can update a category when authenticated', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->putJson("/api/v1/categories/{$category->id}", [
        'name' => 'Updated Name',
        'description' => 'Updated description',
    ]);

    $response->assertOk()
        ->assertJson([
            'message' => 'Category updated successfully',
        ]);

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
    ]);
});

it('cannot update a category when unauthenticated', function () {
    $category = Category::factory()->create();

    $response = $this->putJson("/api/v1/categories/{$category->id}", [
        'name' => 'Updated Name',
    ]);

    $response->assertUnauthorized();
});

it('returns 404 when updating a non-existent category', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->putJson('/api/v1/categories/non-existent-id', [
        'name' => 'Updated Name',
    ]);

    $response->assertNotFound();
});

/**
 * DESTROY
 */
it('can delete a category when authenticated', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();


    Sanctum::actingAs($user, ['*']);
    $response = $this->deleteJson("/api/v1/categories/{$category->id}");

    $response->assertOk()
        ->assertJson([
            'message' => 'Category deleted successfully',
        ]);

    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});

it('cannot delete a category when unauthenticated', function () {
    $category = Category::factory()->create();

    $response = $this->deleteJson("/api/v1/categories/{$category->id}");

    $response->assertUnauthorized();
});

it('returns 404 when deleting a non-existent category', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user, ['*']);
    $response = $this->deleteJson('/api/v1/categories/non-existent-id');

    $response->assertNotFound();
});
