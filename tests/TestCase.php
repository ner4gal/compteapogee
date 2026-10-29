<?php

namespace Tests;

use App\Models\ApogeeUser;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Logs in a user whose APOGEE access has been granted, so CheckApogeeUser lets them through.
     */
    protected function actingAsApprovedUser(array $attributes = []): User
    {
        $user = User::factory()->create($attributes);

        ApogeeUser::forceCreate([
            'etablissement' => 'Faculté des Sciences',
            'nom_prenom' => $user->name,
            'email' => $user->email,
            'nom_utilisateur_apogee' => 'user' . $user->id,
            'acces_apogee_statut' => 'Accès accordé',
        ]);

        $this->actingAs($user);

        return $user;
    }
}
