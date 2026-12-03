<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class LoginRedirectTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function login_test(): void
    {
        // Crio um tutor
        $tutor = User::factory()->create();

        // Acting como tutor acesso dashboard
        $this->actingAs($tutor)
            ->get('/dashboard')
            ->assertOk();
    }
}
