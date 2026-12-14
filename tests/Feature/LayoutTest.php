<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_is_french_private_and_uses_page_titles(): void
    {
        $this->actingAsApprovedUser();

        $html = $this->get(route('inscription-annee-anterieure'))->assertOk()->getContent();

        $this->assertStringContainsString('<html lang="fr"', $html);
        $this->assertStringContainsString('<meta name="robots" content="noindex, nofollow">', $html);
        $this->assertMatchesRegularExpression('/<title>Demande d(&#039;|.)inscription administrative .* \|\s+Apogée UIT/u', $html);
        $this->assertStringNotContainsString('Dashmix - Bootstrap', $html);
        $this->assertStringNotContainsString('pixelcave', $html);
        $this->assertStringContainsString('href="' . asset('assets/media/favicons/logo.png') . '"', $html);
        $this->assertStringNotContainsString('>nscription', $html);
    }

    public function test_heavy_libraries_load_only_where_used(): void
    {
        $this->actingAsApprovedUser();
        $html = $this->get(route('home'))->assertOk()->getContent();

        foreach (['dataTables.min.js', 'pdfmake.min.js', 'chart.umd.js', 'db_corporate_slim.min.js'] as $script) {
            $this->assertStringNotContainsString($script, $html);
        }

        $this->actingAs(User::factory()->create(['email' => 'karim.elalkaoui1@uit.ac.ma']));
        $admin = $this->get(route('admindashboard'))->assertOk()->getContent();

        $this->assertStringContainsString('dataTables.min.js', $admin);
        $this->assertStringContainsString('be_tables_datatables.min.js', $admin);
        $this->assertLessThan(
            strpos($admin, 'dataTables.min.js'),
            strpos($admin, 'dashmix.app.min.js'),
            'DataTables must load after the Dashmix core (jQuery/Bootstrap helpers).'
        );
    }
}
