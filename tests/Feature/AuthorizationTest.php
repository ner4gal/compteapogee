<?php

namespace Tests\Feature;

use App\Mail\ApogeeStatusChanged;
use App\Models\ApogeeUser;
use App\Models\DemandeCalculNotesAnterieure;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function demandOwnedBy(User $user): DemandeCalculNotesAnterieure
    {
        return DemandeCalculNotesAnterieure::create([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_name' => $user->name,
            'etablissement' => 'Faculté des Sciences',
            'NomPrenomETD' => 'Etudiant Test',
            'NumETD' => '12345678',
            'date_demande' => '2026-10-01',
            'cycle' => 'Licence',
            'filiere' => 'Info',
            'annee_universitaire' => '2024-2025',
            'semesters' => ['S1'],
            'Raison' => 'Retard',
            'statut' => 'En attente',
        ]);
    }

    private function pendingApogeeUser(): ApogeeUser
    {
        return ApogeeUser::forceCreate([
            'etablissement' => 'Faculté des Sciences',
            'nom_prenom' => 'Demandeur',
            'email' => 'demandeur@uit.ac.ma',
            'nom_utilisateur_apogee' => 'demandeur',
            'acces_apogee_statut' => 'Traitement en cours',
        ]);
    }

    public function test_regular_user_cannot_use_admin_routes(): void
    {
        $this->actingAsApprovedUser();
        $pending = $this->pendingApogeeUser();

        $this->get(route('admindashboard'))->assertForbidden();
        $this->put(route('admin.update-status', $pending->id), ['status' => 'Accès accordé'])->assertForbidden();
        $this->delete(route('admin.apogee-users.destroy', $pending->id))->assertForbidden();

        $this->assertSame('Traitement en cours', $pending->fresh()->acces_apogee_statut);
    }

    public function test_admin_can_grant_access_and_mail_is_sent(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create(['email' => 'karim.elalkaoui1@uit.ac.ma']));
        $pending = $this->pendingApogeeUser();

        $this->put(route('admin.update-status', $pending->id), ['status' => 'Accès accordé'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame('Accès accordé', $pending->fresh()->acces_apogee_statut);
        Mail::assertSent(ApogeeStatusChanged::class);
    }

    public function test_mail_failure_keeps_status_and_warns_admin(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('SMTP down'));
        $this->actingAs(User::factory()->create(['email' => 'karim.elalkaoui1@uit.ac.ma']));
        $pending = $this->pendingApogeeUser();

        $this->put(route('admin.update-status', $pending->id), ['status' => 'Accès refusé'])
            ->assertRedirect()
            ->assertSessionHas('warning');

        $this->assertSame('Accès refusé', $pending->fresh()->acces_apogee_statut);
    }

    public function test_user_cannot_view_or_update_another_users_demand(): void
    {
        $other = User::factory()->create();
        $demand = $this->demandOwnedBy($other);
        $this->actingAsApprovedUser();

        $this->get(route('demande.calcul.show', $demand->id))->assertForbidden();
        $this->put(route('demande.calcul.update', $demand->id), [
            'etbl' => 'Autre', 'dateDM' => '2026-10-02', 'NomPrenomETD' => 'Pirate', 'NumETD' => '1',
            'cycle' => 'Master', 'filiere' => 'X', 'AnneeCon' => '2025-2026', 'semesters' => ['S2'],
        ])->assertForbidden();

        $this->assertSame('Etudiant Test', $demand->fresh()->NomPrenomETD);
    }

    public function test_admin_can_only_set_known_demand_statuses(): void
    {
        $demand = $this->demandOwnedBy(User::factory()->create());
        $this->actingAs(User::factory()->create(['email' => 'karim.elalkaoui1@uit.ac.ma']));

        $this->put(route('admin.calcul-notes.update-status', $demand->id), ['status' => 'n importe quoi'])
            ->assertSessionHasErrors('status');
        $this->assertSame('En attente', $demand->fresh()->statut);

        $this->put(route('admin.calcul-notes.update-status', $demand->id), ['status' => 'Traité'])
            ->assertSessionHas('success');
        $this->assertSame('Traité', $demand->fresh()->statut);
    }

    public function test_owner_and_admin_can_view_the_demand(): void
    {
        $owner = $this->actingAsApprovedUser();
        $demand = $this->demandOwnedBy($owner);

        $this->get(route('demande.calcul.show', $demand->id))->assertOk();

        $this->actingAs(User::factory()->create(['email' => 'karim.elalkaoui1@uit.ac.ma']));
        $this->get(route('demande.calcul.show', $demand->id))->assertOk();
    }
}
