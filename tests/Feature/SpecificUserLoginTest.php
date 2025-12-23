<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpecificUserLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_specific_user_can_login()
    {
        // Create user with specific credentials and no 2FA to ensure direct login
        $user = User::factory()->withoutTwoFactor()->create([
            'email' => 'nasrin98jb@gmail.com',
            'password' => bcrypt('11111111'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'nasrin98jb@gmail.com',
            'password' => '11111111',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
