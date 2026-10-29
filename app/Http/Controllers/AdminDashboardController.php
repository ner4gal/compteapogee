<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ApogeeUser;
use App\Models\DoctoratInscription;
use App\Models\DemandeCalculNotesAnterieure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApogeeStatusChanged;
use App\Models\InscAnneeAnterieure;
use App\Models\ResultatEtudiant;
use App\Models\AnnulationInscription;
use App\Models\SuppressionNoteEtudiant;
use App\Models\ResulataModule;
use App\Models\VerrouillageCompteApogee;


class AdminDashboardController extends Controller
{
    public function index()
    {
        // Retrieve all users
        $users = ApogeeUser::all();
        
        // Retrieve all Doctorat Inscription demands
        $doctoratDemands = DoctoratInscription::all();
        
        // Retrieve all Calcul des Notes demands (adjust model name as needed)
        $calculNotesDemands = DemandeCalculNotesAnterieure::all();

        // Retrieve all InscAnneeAnterieure demands
        $inscAnneeAnterieureDemands = InscAnneeAnterieure::all();
        // Retrieve all ResultatEtudiant demands
        $resultatEtudiantDemands = ResultatEtudiant::all();
        // Retrieve all AnnulationInscription demands
        $annulationInscriptionDemands = AnnulationInscription::all();
        // Retrieve all SuppressionNoteEtudiant demands
        $suppressionNoteEtudiantDemands = SuppressionNoteEtudiant::all();
        // Retrieve all AnnulationInscription demands
        $annulationInscriptionDemands = AnnulationInscription::all();
        // Retrieve all SuppressionNoteEtudiant demands
        $suppressionNoteEtudiantDemands = SuppressionNoteEtudiant::all();
        // Retrieve all InsertionResultatModule demands 
        $insertionResultatModuleDemands = ResulataModule::all();
        $verrouillageCompteApogeeDemands = VerrouillageCompteApogee::all();

        // Pass the data to the admin dashboard view
        return view('admindashboard', compact('users', 'doctoratDemands', 'calculNotesDemands',
            'inscAnneeAnterieureDemands', 'resultatEtudiantDemands', 'annulationInscriptionDemands',
            'suppressionNoteEtudiantDemands', 'insertionResultatModuleDemands',
            'verrouillageCompteApogeeDemands'));
    }
    // app/Http/Controllers/AdminDashboardController.php
public function updateStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|in:Traitement en cours,Accès accordé,Accès refusé'
    ]);

    $user = ApogeeUser::findOrFail($id);
    $user->update(['acces_apogee_statut' => $validated['status']]);

    // Optional: Send email notification when status changes
    if (in_array($validated['status'], ['Accès accordé', 'Accès refusé'])) {
        try {
            Mail::to($user->email)->send(new ApogeeStatusChanged($validated['status']));
        } catch (\Throwable $e) {
            // The status is already saved: report the mail failure instead of returning a 500.
            report($e);

            return back()->with('warning', "Statut mis à jour pour {$user->nom_prenom}, mais l'e-mail de notification n'a pas pu être envoyé.");
        }
    }

    return back()->with('success', "Statut mis à jour pour {$user->nom_prenom}!");
}
}
