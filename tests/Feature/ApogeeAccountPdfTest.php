<?php

namespace Tests\Feature;

use App\Models\ApogeeUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ApogeeAccountPdfTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return [
            'etbl' => 'Faculté des Sciences',
            'dateDM' => '2026-10-01',
            'nomPrenomUser' => 'Agent Test',
            'userName' => 'agent.test',
            'fonction' => 'Gestionnaire',
            'p1' => 'on',
            'p9' => 'T',
        ];
    }

    public static function routes(): array
    {
        return [
            'creation' => ['generate.doc'],
            'modification' => ['DommendModification.doc'],
        ];
    }

    #[DataProvider('routes')]
    public function test_valid_input_returns_a_pdf_and_saves_the_profile(string $route): void
    {
        $user = $this->actingAsApprovedUser();

        $response = $this->postJson(route($route), $this->payload())->assertOk();

        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertSame('agent.test', ApogeeUser::where('email', $user->email)->sole()->nom_utilisateur_apogee);
    }

    #[DataProvider('routes')]
    public function test_invalid_input_returns_422(string $route): void
    {
        $this->actingAsApprovedUser();

        $this->postJson(route($route), ['p9' => 'X'] + $this->payload())
            ->assertStatus(422)
            ->assertJsonValidationErrors(['p9']);
    }

    #[DataProvider('routes')]
    public function test_guest_is_redirected_to_login(string $route): void
    {
        $this->post(route($route), $this->payload())->assertRedirect(route('login'));
    }

    public function test_new_user_without_profile_can_request_an_account(): void
    {
        // generate.doc is reachable before the APOGEE profile exists (CheckApogeeUser allow-list).
        $this->actingAs($user = User::factory()->create());

        $this->postJson(route('generate.doc'), $this->payload())->assertOk();

        $this->assertSame('Traitement en cours', ApogeeUser::where('email', $user->email)->sole()->acces_apogee_statut);
    }
}
