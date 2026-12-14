<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PdfPreviewModalTest extends TestCase
{
    use RefreshDatabase;

    public static function formPages(): array
    {
        return [
            'inscription' => ['inscription-annee-anterieure'],
            'doctorat' => ['doctorat.inscription.show'],
            'calcul notes' => ['calcul.notes.show'],
            'resultat etudiant' => ['insertion.resultat.etudiant'],
            'resultat module' => ['insertion.module.form'],
            'annulation' => ['annulation.inscription.form'],
            'suppression' => ['suppression.note.etudiant.form'],
            'verrouillage' => ['verrouillage.compte.apogee.form'],
        ];
    }

    #[DataProvider('formPages')]
    public function test_form_page_renders_the_shared_pdf_preview(string $route): void
    {
        $this->actingAsApprovedUser();

        $html = $this->get(route($route))->assertOk()->getContent();

        $this->assertStringContainsString('data-pdf-preview', $html);
        $this->assertStringContainsString('id="pdfPreviewFrame"', $html);
        $this->assertSame(1, substr_count($html, 'assets/js/pdf-preview.js'));
        $this->assertMatchesRegularExpression('/download="demande_[a-z_]+_\d{4}-\d{2}-\d{2}\.pdf"/', $html);

        // The hosting malware scanner strips iframes hidden with an inline style.
        $this->assertDoesNotMatchRegularExpression('/<iframe[^>]*display:\s*none/i', $html);
    }

    public function test_headers_sent_by_the_modal_get_a_422_json_response(): void
    {
        $this->actingAsApprovedUser();
        $headers = ['Accept' => 'application/json, application/pdf', 'X-Requested-With' => 'XMLHttpRequest'];

        $this->post(route('verrouillage.compte.apogee.store'), [], $headers)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['etablissement']);
    }

    public function test_old_pdf_only_accept_header_was_redirected(): void
    {
        // Why the modal sends JSON first: with Accept: application/pdf, Laravel redirects
        // and fetch() loaded the form page into the preview.
        $this->actingAsApprovedUser();

        $this->post(route('verrouillage.compte.apogee.store'), [], ['Accept' => 'application/pdf', 'X-Requested-With' => 'XMLHttpRequest'])
            ->assertRedirect();
    }
}
