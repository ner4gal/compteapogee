<?php

namespace Tests\Feature;

use App\Models\ApogeeUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApogeeAccountPagesTest extends TestCase
{
    use RefreshDatabase;

    private function profileOf(User $user): ApogeeUser
    {
        return ApogeeUser::where('email', $user->email)->sole();
    }

    public function test_modification_page_is_prefilled_from_the_profile(): void
    {
        $user = $this->actingAsApprovedUser();
        $profile = $this->profileOf($user);
        $profile->forceFill([
            'fonction' => 'Gestionnaire', 'centre_gestion' => ['CGS'],
            'privileges_apogee' => ['Résultat', 'Théses HDR'], 'responsable_apogee_access' => 'T',
        ])->save();

        $html = $this->get(route('apogee.show', $profile->id))->assertOk()->getContent();

        $this->assertStringContainsString('action="' . route('DommendModification.doc') . '"', $html);
        $this->assertMatchesRegularExpression('/name="p3" id="p3" value="✅"\s+checked/', $html);
        $this->assertMatchesRegularExpression('/name="p8" id="p8" value="✅"\s+checked/', $html);
        $this->assertDoesNotMatchRegularExpression('/name="p1" id="p1" value="✅"\s+checked/', $html);
        $this->assertMatchesRegularExpression('/id="radioT" value="T"\s+checked/', $html);
        $this->assertStringContainsString('<option value="CGS" selected>', $html);
        $this->assertStringContainsString('value="Gestionnaire"', $html);
    }

    public function test_confirmation_is_required_only_when_access_is_active(): void
    {
        $this->actingAsApprovedUser();
        $this->get(route('compte-fonctionnel-apogee.show'))->assertSee('data-confirm=', false)->assertSee('Votre accès APOGEE est actif.');

        // A new user (no profile yet) can request an account without confirmation.
        $this->actingAs(User::factory()->create());
        $this->get(route('CreateAppogetDemand'))->assertOk()->assertDontSee('data-confirm=', false);
    }

    public function test_access_page_explains_each_status(): void
    {
        $this->actingAs($user = User::factory()->create());
        $this->get(route('Profile'))->assertOk()->assertSee('Faire ma demande de compte APOGEE');

        ApogeeUser::forceCreate([
            'etablissement' => 'Faculté des Sciences', 'nom_prenom' => 'X', 'email' => $user->email,
            'nom_utilisateur_apogee' => 'x', 'acces_apogee_statut' => 'Traitement en cours',
        ]);
        $this->get(route('Profile'))->assertSee('Le service APOGEE la vérifie');

        $this->profileOf($user)->update(['acces_apogee_statut' => 'Accès refusé']);
        $this->get(route('Profile'))->assertSee("Votre demande n'a pas été acceptée", false);
    }
}
