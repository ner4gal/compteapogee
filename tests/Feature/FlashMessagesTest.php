<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_middleware_redirect_message_is_displayed(): void
    {
        // A user without an APOGEE profile is sent to the profile page with an error.
        $this->actingAs(User::factory()->create());

        $this->followingRedirects()
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Veuillez compléter votre profil Apogée', false);
    }
}
