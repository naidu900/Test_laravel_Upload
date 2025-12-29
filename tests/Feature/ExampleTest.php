<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this
        ->withoutMiddleware()  
        ->get('/invokeTest');

    $response->assertStatus(200);
});


//! creating sample test for practice
test('Display successfully', function () {
    $response = $this->withoutMiddleware()->get('/');
    $response->assertStatus(200);
});
