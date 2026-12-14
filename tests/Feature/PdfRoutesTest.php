<?php

namespace Tests\Feature;

use App\Models\AnnulationInscription;
use App\Models\DemandeCalculNotesAnterieure;
use App\Models\InscAnneeAnterieure;
use App\Models\ResulataModule;
use App\Models\ResultatEtudiant;
use App\Models\SuppressionNoteEtudiant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Every form that generates a PDF: valid input returns a PDF and stores the demand, invalid
 * input returns a 422 with the errors (what the preview modal displays), guests are redirected.
 * Doctorat and verrouillage have their own test classes.
 */
class PdfRoutesTest extends TestCase
{
    use RefreshDatabase;

    private const STUDENTS = [['apogee' => '12345678', 'name' => 'Etudiant Un']];

    public static function createRoutes(): array
    {
        $common = ['etbl' => 'Faculté des Sciences', 'dateDM' => '2026-10-01', 'typ' => 'Licence', 'flr' => 'Informatique'];
        $perStudent = $common + [
            'NomPrenom' => 'Etudiant Un', 'NumApogee' => '12345678', 'Semestre' => 'semestre 1',
            'AnneeCon' => '2024-2025', 'raison' => 'Retard',
        ];

        return [
            'inscription' => ['/inscription-annee-anterieure', InscAnneeAnterieure::class, $common + [
                'nrtDM' => 'Réinscription', 'aneINS' => '2024-2025', 'mtf' => 'Retard', 'students' => self::STUDENTS,
            ], 'nrtDM'],
            'annulation' => ['/demande-annulation-inscription-annee-anterieure', AnnulationInscription::class, $common + [
                'aneINS' => '2024-2025', 'mtf' => 'Annulation', 'students' => self::STUDENTS,
            ], 'students'],
            'resultat etudiant' => ['/insertion-resultat-etudiant', ResultatEtudiant::class, $perStudent + [
                'nrtDM' => 'Insertion de notes',
                'modules' => [['M' => 'Algèbre', 'S' => 'Normale', 'NI' => '8', 'NC' => '12']],
            ], 'modules.0.NC'],
            'suppression' => ['/suppression-note-annee-anterieure', SuppressionNoteEtudiant::class, $perStudent + [
                'nrtDM' => 'Suppression des notes',
                'modules' => [['M' => 'Algèbre', 'S' => 'Normale', 'NI' => '8']],
            ], 'NumApogee'],
            'resultat module' => ['/insertion-resultat-module', ResulataModule::class, $common + [
                'module' => 'Algèbre', 'nrtDM' => 'Insertion de notes', 'Semestre' => '1', 'AnneeCon' => '2024-2025',
                'raso' => 'Retard', 'ResP' => 'Pr. Responsable', 'Cordi' => 'Pr. Coordinateur',
                'students' => [['apogee' => '1', 'name' => 'Etudiant', 'session' => 'Normale', 'note_initiale' => '8', 'note_corrigee' => '12']],
            ], 'Cordi'],
            'calcul notes' => ['/demande-calcul-notes', DemandeCalculNotesAnterieure::class, [
                'etbl' => 'Faculté des Sciences', 'dateDM' => '2026-10-01', 'NomPrenomETD' => 'Etudiant Un',
                'NumETD' => '12345678', 'cycle' => 'Licence', 'filiere' => 'Info', 'AnneeCon' => '2024-2025',
                'semesters' => ['S1', 'S2'], 'mtf' => 'Retard',
            ], 'semesters'],
        ];
    }

    #[DataProvider('createRoutes')]
    public function test_valid_input_returns_a_pdf_and_stores_the_demand(string $url, string $model, array $payload): void
    {
        $user = $this->actingAsApprovedUser();

        $response = $this->postJson($url, $payload);

        $response->assertOk();
        $this->assertStringStartsWith('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());

        $demand = $model::sole();
        $this->assertSame($user->id, (int) $demand->user_id);
        $this->assertSame('En attente', $demand->statut);
    }

    #[DataProvider('createRoutes')]
    public function test_invalid_input_returns_422_with_errors(string $url, string $model, array $payload, string $missing): void
    {
        $this->actingAsApprovedUser();
        data_forget($payload, $missing);

        $this->postJson($url, $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors([$missing]);

        $this->assertSame(0, $model::count());
    }

    #[DataProvider('createRoutes')]
    public function test_guest_is_redirected_to_login(string $url, string $model, array $payload): void
    {
        $this->post($url, $payload)->assertRedirect(route('login'));

        $this->assertSame(0, $model::count());
    }

    #[DataProvider('createRoutes')]
    public function test_user_cannot_choose_the_status_of_a_new_demand(string $url, string $model, array $payload): void
    {
        $this->actingAsApprovedUser();

        $this->postJson($url, $payload + ['statut' => 'Traité'])->assertOk();

        $this->assertSame('En attente', $model::sole()->statut);
    }

    public static function updateRoutes(): array
    {
        return [
            'inscription' => ['inscription', 'inscription-annee-anterieure.update', 'cycle', 'Master'],
            'annulation' => ['annulation', 'annulation.inscription.update', 'cycle', 'Master'],
            'resultat etudiant' => ['resultat etudiant', 'insertion.etudiant.update', 'Semestre', 'semestre 3'],
            'suppression' => ['suppression', 'suppression.note.etudiant.update', 'cycle', 'Master'],
            'resultat module' => ['resultat module', 'insertion.module.update', 'cycle', 'Master'],
            'calcul notes' => ['calcul notes', 'demande.calcul.update', 'annee_universitaire', '2025-2026'],
        ];
    }

    #[DataProvider('updateRoutes')]
    public function test_owner_update_saves_every_field_and_returns_a_pdf(string $create, string $route, string $column, string $expected): void
    {
        [$url, $model, $payload] = self::createRoutes()[$create];
        $this->actingAsApprovedUser();
        $this->postJson($url, $payload)->assertOk();
        $demand = $model::sole();

        // Change one field that the old update() methods dropped or misnamed.
        $changes = [
            'cycle' => ['typ' => 'Master'],
            'Semestre' => ['Semestre' => 'semestre 3'],
            'annee_universitaire' => ['AnneeCon' => '2025-2026'],
        ][$column];

        $response = $this->put(route($route, $demand->id), array_merge($payload, $changes));

        $response->assertOk();
        $this->assertStringStartsWith('%PDF', $response->getContent());
        $this->assertSame($expected, $demand->fresh()->{$column});
    }

    public function test_other_users_cannot_update_a_demand(): void
    {
        [$url, , $payload] = self::createRoutes()['inscription'];
        $this->actingAsApprovedUser();
        $this->postJson($url, $payload)->assertOk();
        $demand = InscAnneeAnterieure::sole();

        $this->actingAsApprovedUser();
        $this->put(route('inscription-annee-anterieure.update', $demand->id), ['typ' => 'Master'] + $payload)
            ->assertForbidden();

        $this->assertSame('Licence', $demand->fresh()->cycle);
    }
}
