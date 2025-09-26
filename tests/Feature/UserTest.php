<?php

use App\Models\User;

class UserTest extends \Illuminate\Foundation\Testing\TestCase
{
    public function testExample()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }
} 