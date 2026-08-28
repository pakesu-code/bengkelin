<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_is_logged_out_and_redirected_to_login()
    {
        // Create a user and authenticate
        $user = User::factory()->create();
        $this->actingAs($user);

        // Send POST request to logout route
        $response = $this->post(route('logout'));

        // Expect redirect to /login (as defined in FortifyServiceProvider)
        $response->assertRedirect('/login');

        // Ensure the user is no longer authenticated
        $this->assertGuest();
    }
}
