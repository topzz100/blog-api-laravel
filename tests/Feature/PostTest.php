<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

function actingUser()
{
    $user = User::factory()->create();

    // return test()->actingAs($user, 'sanctum');
    return Sanctum::actingAs($user);
}

/**
 * INDEX
 */
it('can retrieve all post', function(){

});