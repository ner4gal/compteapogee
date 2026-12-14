<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_demand_in_the_catalogue_points_to_an_existing_route(): void
    {
        foreach (config('demandes.categories') as $category) {
            foreach ($category['items'] as $item) {
                $this->assertTrue(Route::has($item['route']), "Unknown route {$item['route']} in config/demandes.php");
                $this->assertNotEmpty($item['description']);
            }
        }
    }

    public function test_menu_lists_every_demand_and_highlights_the_current_page(): void
    {
        $this->actingAsApprovedUser();

        $html = $this->get(route('inscription-annee-anterieure'))->assertOk()->getContent();

        foreach (config('demandes.categories') as $category) {
            foreach ($category['items'] as $item) {
                $this->assertStringContainsString('href="' . route($item['route']) . '"', $html);
            }
        }
        $this->assertMatchesRegularExpression(
            '/class="dropdown-item uit-menu-item active" href="' . preg_quote(route('inscription-annee-anterieure'), '/') . '"\s+aria-current="page"/',
            $html
        );
        // Template leftovers are gone.
        $this->assertStringNotContainsString('>Projects<', $html);
        $this->assertStringNotContainsString('>More<', $html);
    }

    public function test_redesigned_page_has_title_and_description_header(): void
    {
        $this->actingAsApprovedUser();

        $this->get(route('inscription-annee-anterieure'))
            ->assertOk()
            ->assertSee('<h1>Inscription administrative (Licence / Master)</h1>', false)
            ->assertSee('Inscrire un ou plusieurs étudiants à une année universitaire antérieure.')
            ->assertDontSee('Apogée UIT | Portail Administratif</h2>', false);
    }

    public function test_flash_messages_are_passed_to_the_toasts_safely(): void
    {
        $this->actingAsApprovedUser();

        $html = $this->withSession(['success' => 'Statut mis à jour </script><b>'])
            ->get(route('inscription-annee-anterieure'))
            ->getContent();

        $this->assertStringContainsString('<script type="application/json" id="uitFlash">', $html);
        $this->assertStringContainsString(json_encode('Statut mis à jour </script><b>', JSON_UNESCAPED_UNICODE | JSON_HEX_TAG), $html);
        $this->assertStringNotContainsString('</script><b>', $html);
        $this->assertStringContainsString('<div id="uitToasts" class="uit-toasts" aria-live="polite"', $html);
    }

    public function test_pilot_form_keeps_every_field_name(): void
    {
        $this->actingAsApprovedUser();

        $html = $this->get(route('inscription-annee-anterieure'))->getContent();

        foreach (['etbl', 'dateDM', 'typ', 'flr', 'nrtDM', 'aneINS', 'mtf', '_token'] as $name) {
            $this->assertStringContainsString('name="' . $name . '"', $html, "missing field $name");
        }
        // Student rows are built from this template with students[i][apogee] / students[i][name].
        $this->assertStringContainsString('data-name="students"', $html);
        $this->assertStringContainsString('data-col="apogee"', $html);
        $this->assertStringContainsString('data-col="name"', $html);
    }
}
