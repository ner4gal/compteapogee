<?php

namespace Tests\Feature;

use App\Models\ResultatEtudiant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WideStudentColumnsTest extends TestCase
{
    use RefreshDatabase;

    public function test_resultat_etudiant_accepts_a_long_list_of_students(): void
    {
        $user = User::factory()->create();
        $names = str_repeat('Nom Prénom Etudiant 12345678, ', 40);

        $demand = ResultatEtudiant::create([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_name' => $user->name,
            'etablissement' => 'Faculté des Sciences',
            'NomPrenom' => $names,
            'NumApogee' => str_repeat('12345678, ', 60),
            'date_demande' => '2026-10-01',
            'cycle' => 'Licence',
            'filiere' => 'Info',
            'nature_demande' => 'Insertion de notes',
            'annee_inscription' => '2024-2025',
            'raison_retard' => 'Retard',
            'modules' => [],
        ]);

        $this->assertSame($names, $demand->fresh()->NomPrenom);
    }
}
