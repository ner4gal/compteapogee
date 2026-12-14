<?php

namespace Tests\Feature;

use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FormHtmlTest extends TestCase
{
    use RefreshDatabase;

    private function assertFormHtmlIsValid(string $html, string $page): void
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html);
        libxml_clear_errors();
        $xpath = new DOMXPath($dom);

        $ids = [];
        foreach ($xpath->query('//*[@id]') as $el) {
            $ids[] = $el->getAttribute('id');
        }
        $duplicates = array_keys(array_filter(array_count_values($ids), fn ($n) => $n > 1));
        $this->assertSame([], $duplicates, "$page: duplicate ids");

        foreach ($xpath->query('//label[@for]') as $label) {
            $for = $label->getAttribute('for');
            $this->assertContains($for, $ids, "$page: <label for=\"$for\"> has no matching element");
        }

        // A radio group is required as soon as one of its radios is.
        $groups = [];
        foreach ($xpath->query('//form//input[@type="radio"]') as $radio) {
            $name = $radio->getAttribute('name');
            $groups[$name] = ($groups[$name] ?? false) || $radio->hasAttribute('required');
        }
        foreach ($groups as $name => $required) {
            $this->assertTrue($required, "$page: radio group \"$name\" is not required");
        }
    }

    public static function createPages(): array
    {
        return array_map(fn ($route) => [$route], [
            'inscription' => 'inscription-annee-anterieure',
            'doctorat' => 'doctorat.inscription.show',
            'calcul notes' => 'calcul.notes.show',
            'resultat etudiant' => 'insertion.resultat.etudiant',
            'resultat module' => 'insertion.module.form',
            'annulation' => 'annulation.inscription.form',
            'suppression' => 'suppression.note.etudiant.form',
            'verrouillage' => 'verrouillage.compte.apogee.form',
            'compte fonctionnel' => 'compte-fonctionnel-apogee.show',
        ]);
    }

    #[DataProvider('createPages')]
    public function test_create_form_html(string $route): void
    {
        $this->actingAsApprovedUser();

        $this->assertFormHtmlIsValid($this->get(route($route))->assertOk()->getContent(), $route);
    }

    public static function editPages(): array
    {
        return [
            'inscription' => ['inscription', 'inscription-annee-anterieure.show'],
            'annulation' => ['annulation', 'annulation.inscription.show'],
            'resultat etudiant' => ['resultat etudiant', 'insertion.etudiant.show'],
            'suppression' => ['suppression', 'suppression.note.etudiant.show'],
            'resultat module' => ['resultat module', 'insertion.resultat.module.show'],
            'calcul notes' => ['calcul notes', 'demande.calcul.show'],
        ];
    }

    #[DataProvider('editPages')]
    public function test_edit_form_html(string $create, string $route): void
    {
        [$url, $model, $payload] = PdfRoutesTest::createRoutes()[$create];
        $this->actingAsApprovedUser();
        $this->postJson($url, $payload)->assertOk();

        $html = $this->get(route($route, $model::sole()->id))->assertOk()->getContent();

        $this->assertFormHtmlIsValid($html, $route);
    }

    public function test_reinscription_is_preselected_when_editing_such_a_demand(): void
    {
        [$url, $model, $payload] = PdfRoutesTest::createRoutes()['inscription'];
        $this->actingAsApprovedUser();
        $this->postJson($url, ['nrtDM' => 'Réinscription'] + $payload)->assertOk();

        $html = $this->get(route('inscription-annee-anterieure.show', $model::sole()->id))->getContent();

        $this->assertMatchesRegularExpression('/id="reinscription"\s+value="Réinscription"\s+checked/', $html);
    }
}
