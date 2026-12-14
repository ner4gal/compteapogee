<?php

namespace Tests\Feature;

use App\Http\Controllers\DoctoratInscriptionController;
use App\Models\DoctoratInscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctoratInscriptionTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(): array
    {
        return [
            'etbl' => 'Faculté des Sciences',
            'ced' => 'CED Sciences',
            'dateDM' => '2026-10-01',
            'nomPrenom' => 'Test Doctorant',
            'date1Ins' => '2023-2024',
            'CIN' => 'AB123456',
            'CNE' => 'R123456789',
            'tel' => '0600000000',
            'email' => 'doctorant@uit.ac.ma',
            'NumApogee' => '12345678',
            'FormationDoctorale' => 'Informatique',
            'StructureRecherche' => 'Laboratoire X',
            'DirThese' => 'Pr. Directeur',
            'aneINS' => '2024-2025',
            'nrtDM' => 'Réinscription',
            'mtf' => 'Retard administratif',
        ];
    }

    private function fakeGooglePdf(): void
    {
        $this->partialMock(DoctoratInscriptionController::class, function ($mock) {
            $mock->shouldAllowMockingProtectedMethods()
                ->shouldReceive('generatePdf')
                ->andReturn('%PDF-1.4 fake');
        });
    }

    public function test_valid_request_returns_pdf_and_stores_demand(): void
    {
        $this->actingAsApprovedUser();
        $this->fakeGooglePdf();

        $response = $this->postJson(route('doctorat.inscription.store'), $this->validPayload());

        $response->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame('%PDF-1.4 fake', $response->getContent());
        $this->assertDatabaseHas('insc_annee_anterieures_doctorat', ['CIN' => 'AB123456', 'nrtDM' => 'Réinscription']);
    }

    public function test_missing_nature_returns_422_instead_of_500(): void
    {
        $this->actingAsApprovedUser();
        $payload = $this->validPayload();
        unset($payload['nrtDM']);

        $this->postJson(route('doctorat.inscription.store'), $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nrtDM']);

        $this->assertSame(0, DoctoratInscription::count());
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->post(route('doctorat.inscription.store'), $this->validPayload())
            ->assertRedirect(route('login'));
    }
}
