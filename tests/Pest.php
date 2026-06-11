<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// uses(
//     Tests\TestCase::class,
// )->in('Feature');

// uses(RefreshDatabase::class)->in('Feature');
uses(
    TestCase::class,
    RefreshDatabase::class
)->in('Feature');
