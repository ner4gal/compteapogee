<?php

namespace App\Http\Controllers;
use App\Models\ResultatEtudiant;

use App\Http\Requests\ResultatEtudiantRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class ResultatEtudiantController extends Controller
{
    public function store(ResultatEtudiantRequest $request)
    {
        // Only validated fields reach the database and the PDF.
        $data = $request->validated();
            // Store the form submission
            $user = auth()->user();
            $nomDemande = "Demande d'insertion ou modification d'un résultat des années antérieures sur le système APOGEE (Par Étudiant)";

    ResultatEtudiant::create([
        'user_id'         => $user->id,
        'user_email'      => $user->email,
        'user_name'       => $user->name,
        'etablissement'   => $data['etbl'],
        'NomPrenom' => $data['NomPrenom'],
        'NumApogee' => $data['NumApogee'],
        'Semestre'        => $data['Semestre'],
        'date_demande'    => $data['dateDM'],
        'cycle'           => $data['typ'],
        'filiere'         => $data['flr'],
        'nature_demande'  => $data['nrtDM'],
        'annee_inscription'=> $data['AnneeCon'],
        'raison_retard'   => $data['raison'],
        'modules'        => $data['modules'],
        'nom_demande'     => $nomDemande,  // Override the default with the dynamic value.
        'statut'            => 'En attente'
    ]);

        // Generate the PDF using a Blade view located at resources/views/pdfs/resultat_etudiant.blade.php
        $pdf = Pdf::loadView('pdf.insertion-resultat-etudiant-pdf', ['data' => $data]);

        // Download the PDF
        return $pdf->download('insertion_resultat_etudiant.pdf');
    }
   public function show($id)
{
    $demande = ResultatEtudiant::findOrFail($id);
    $this->authorizeOwner($demande);
    $etablissements = [
        'Faculté des Langues des Lettres et des Arts',
        'Faculté des Sciences Humaines et Sociales',
        'Faculté des Sciences',
        'Faculté d\'Economie et de Gestion',
        'Faculté des Sciences Juridiques et Politiques',
        'Ecole Nationale de Commerce et de Gestion',
        'Ecole Nationale des Sciences Appliquées',
        'Ecole Supérieure de Technologie',
        'Ecole Nationale Supérieure de Chimie',
        'Ecole Supérieure d\'Education et de Formation',
        'Institut des Métiers de Sport'
    ];
    return view('insertion-resultat-etudiant.show', compact('demande', 'etablissements'));
}
public function update(ResultatEtudiantRequest $request, $id)
{
    // Get the authenticated user
    $user = auth()->user();

    // Find the existing record
    $resultat = ResultatEtudiant::findOrFail($id);
    $this->authorizeOwner($resultat);

    // Validated by ResultatEtudiantRequest
    $resultat->update([
        'etablissement' => $request->etbl,
        'NomPrenom' => $request->NomPrenom,
        'NumApogee' => $request->NumApogee,
        'date_demande' => $request->dateDM,
        'cycle' => $request->typ,
        'filiere' => $request->flr,
        'Semestre' => $request->Semestre,
        'nature_demande' => $request->nrtDM,
        'annee_inscription' => $request->AnneeCon,
        'raison_retard' => $request->raison,
        'modules' => $request->modules,
        'nom_demande' => "Demande d'insertion ou modification d'un résultat des années antérieures sur le système APOGEE (Par Étudiant)",
        // An edited demand goes back to "En attente" for review.
        'statut' => 'En attente',
    ]);

    // Prepare data for PDF
    $pdfData = [
        'etbl' => $request->etbl,
        'dateDM' => $request->dateDM,
        'NomPrenom' => $request->NomPrenom,
        'NumApogee' => $request->NumApogee,
        'typ' => $request->typ,
        'flr' => $request->flr,
        'Semestre' => $request->Semestre,
        'AnneeCon' => $request->AnneeCon,
        'nrtDM' => $request->nrtDM,
        'raison' => $request->raison,
        'modules' => $request->modules,
        'user_name' => $user->name,
        'user_email' => $user->email,
    ];

    // Debug: Check what data is being sent to the PDF view
    // return response()->json($pdfData);

    // Regenerate the PDF
    $pdf = Pdf::loadView('pdf.insertion-resultat-etudiant-pdf', ['data' => $pdfData]);

    // Return the updated PDF for download
    return $pdf->download('insertion_resultat_etudiant_modifie.pdf');
}
}
