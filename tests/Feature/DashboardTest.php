<?php

namespace Tests\Feature;

use App\Http\Controllers\DoctoratInscriptionController;
use App\Models\DemandeCalculNotesAnterieure;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_dashboard_shows_the_catalogue_and_a_helpful_empty_state(): void
    {
        $this->actingAsApprovedUser();

        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringContainsString('Aucune demande pour le moment', $html);
        foreach (config('demandes.categories') as $category) {
            foreach ($category['items'] as $item) {
                $this->assertStringContainsString('href="' . route($item['route']) . '"', $html);
            }
        }
        $this->assertStringContainsString('Mon compte APOGEE', $html);
    }

    public function test_every_type_of_demand_is_listed_with_its_status_and_link(): void
    {
        $user = $this->actingAsApprovedUser();
        $this->partialMock(DoctoratInscriptionController::class, function ($mock) {
            $mock->shouldAllowMockingProtectedMethods()->shouldReceive('generatePdf')->andReturn('%PDF-1.4 fake');
        });

        foreach (PdfRoutesTest::createRoutes() as [$url, , $payload]) {
            $this->postJson($url, $payload)->assertOk();
        }
        $this->postJson(route('verrouillage.compte.apogee.store'), [
            'etablissement' => 'Faculté des Sciences', 'date_demande' => '2026-10-01', 'fonction' => 'Gestionnaire',
            'nom_prenom' => 'Agent', 'username_apogee' => 'agent.fs', 'motif_verrouillage' => 'Départ',
        ])->assertOk();
        $this->postJson(route('doctorat.inscription.store'), [
            'etbl' => 'Faculté des Sciences', 'ced' => 'CED', 'dateDM' => '2026-10-01', 'nomPrenom' => 'Doctorant Test',
            'date1Ins' => '2023-2024', 'CIN' => 'AB1', 'CNE' => 'R1', 'tel' => '06', 'email' => 'd@uit.ac.ma', 'NumApogee' => '1',
            'FormationDoctorale' => 'Info', 'StructureRecherche' => 'Labo', 'DirThese' => 'Pr', 'aneINS' => '2024-2025',
            'nrtDM' => 'Réinscription', 'mtf' => 'Retard',
        ])->assertOk();

        $calcul = DemandeCalculNotesAnterieure::sole();
        $calcul->update(['statut' => 'Rejeté']);

        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertSame(8, substr_count($html, '<tr data-status='), 'one row per demand, all types included');
        $this->assertStringContainsString('Doctorant Test', $html);
        $this->assertStringContainsString('agent.fs', $html);
        $this->assertStringContainsString('uit-badge-danger', $html);
        $this->assertStringContainsString('Refusé', $html);
        $this->assertStringContainsString('href="' . route('demande.calcul.show', $calcul->id) . '"', $html);
        $this->assertStringContainsString('data-filter="refuse"', $html);
        $this->assertStringContainsString('data-filter="en-attente"', $html);

        // Another user sees none of these demands.
        $this->actingAsApprovedUser();
        $this->get(route('home'))->assertSee('Aucune demande pour le moment');
    }

    public function test_user_without_apogee_profile_is_sent_to_complete_it(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'karim.elalkaoui1@uit.ac.ma']));

        $this->get(route('home'))->assertOk()->assertSee('Compléter mon profil');
    }

    public function test_demands_page_shows_the_catalogue(): void
    {
        $this->actingAsApprovedUser();

        $this->get(route('Demands'))->assertOk()
            ->assertSee('<h1>Demandes administratives</h1>', false)
            ->assertSee('Nouvelle demande');
    }
}
