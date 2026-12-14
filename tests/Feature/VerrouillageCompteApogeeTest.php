<?php

namespace Tests\Feature;

use App\Models\VerrouillageCompteApogee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VerrouillageCompteApogeeTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(): array
    {
        return [
            'etablissement' => 'Faculté des Sciences',
            'date_demande' => '2026-10-01',
            'fonction' => 'Gestionnaire',
            'nom_prenom' => 'Agent Test',
            'username_apogee' => 'agent.test',
            'motif_verrouillage' => 'Départ à la retraite',
        ];
    }

    public function test_valid_request_returns_pdf_and_fills_both_motif_columns(): void
    {
        $this->actingAsApprovedUser();

        $this->postJson(route('verrouillage.compte.apogee.store'), $this->validPayload())
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $demand = VerrouillageCompteApogee::sole();
        $this->assertSame('Départ à la retraite', $demand->motif_verrouillage);
        $this->assertSame('Départ à la retraite', $demand->resultat_verrouillage);
    }

    public function test_invalid_request_returns_422(): void
    {
        $this->actingAsApprovedUser();

        $this->postJson(route('verrouillage.compte.apogee.store'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['etablissement', 'motif_verrouillage']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->post(route('verrouillage.compte.apogee.store'), $this->validPayload())
            ->assertRedirect(route('login'));
    }
}
