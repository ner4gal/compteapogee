<?php

namespace App\Http\Controllers;

use App\Models\SuppressionNoteEtudiant; // Ensure this model exists and has the required fields in $fillable.
use App\Http\Requests\SuppressionNoteEtudiantRequest;
use Barryvdh\DomPDF\Facade\Pdf;

class SuppressionNoteEtudiantController extends Controller
{
    /**
     * Display the suppression form.
     */
    public function showForm()
    {
        // Returns the view for the suppression demand form.
        return view('demande-suppression-note-annee-anterieure');
    }

    /**
     * Process the form submission, store the demand (including the statut and NumApogee), and generate the PDF.
     */
    public function store(SuppressionNoteEtudiantRequest $request)
    {
        // Only validated fields reach the database and the PDF.
        $data = $request->validated();
        $user = auth()->user();
        $nomDemande = "Demande de suppression des notes de l'année antérieure (Par Étudiant)";

        // Save the suppression demand record.
        SuppressionNoteEtudiant::create([
            'user_id'           => $user->id,
            'user_email'        => $user->email,
            'user_name'         => $user->name,
            'etablissement'     => $data['etbl'],
            'NomPrenom'         => $data['NomPrenom'],
            'NumApogee'         => $data['NumApogee'],
            'date_demande'      => $data['dateDM'],
            'cycle'             => $data['typ'],
            'filiere'           => $data['flr'],
            'Semestre'          => $data['Semestre'],
            'annee_inscription' => $data['AnneeCon'],
            'nature_demande'    => $data['nrtDM'],
            'raison_retard'     => $data['raison'], // Reason for suppression
            'modules'           => $data['modules'],
            'nom_demande'       => $nomDemande,
            'statut'            => 'En attente'
        ]);

        // Generate the PDF using the designated Blade view.
        $pdf = Pdf::loadView('pdf.suppression-note-etudiant-pdf', ['data' => $data])
                  ->setPaper('a4', 'portrait');

        // Return the generated PDF as a downloadable file.
        return $pdf->download('suppression_note_etudiant.pdf');
    }
    public function show($id)
    {
        $demand = SuppressionNoteEtudiant::findOrFail($id);
        $this->authorizeOwner($demand);
        return view('suppression-note-etudiant.show', compact('demand'));
    }
    public function update(SuppressionNoteEtudiantRequest $request, $id)
{
    // Retrieve the existing demand or throw a 404 error if not found.
    $demand = \App\Models\SuppressionNoteEtudiant::findOrFail($id);
    $this->authorizeOwner($demand);

    $validatedData = $request->validated();

    // Prepare the updated data
    $nomDemande = "Demande de suppression des notes de l'année antérieure (Par Étudiant)";
    $updateData = [
        'etablissement'     => $validatedData['etbl'],
        'date_demande'      => $validatedData['dateDM'],
        'NomPrenom'         => $validatedData['NomPrenom'],
        'NumApogee'         => $validatedData['NumApogee'],
        'cycle'             => $validatedData['typ'],
        'filiere'           => $validatedData['flr'],
        'Semestre'          => $validatedData['Semestre'],
        'annee_inscription' => $validatedData['AnneeCon'],
        'nature_demande'    => $validatedData['nrtDM'],
        'raison_retard'     => $validatedData['raison'],
        'modules'           => $validatedData['modules'],
        'nom_demande'       => $nomDemande,
        // An edited demand goes back to "En attente" for review.
        'statut'            => 'En attente'
    ];

    // Update the record
    $demand->update($updateData);

    // Option 1: Generate the updated PDF and return it as a download
    $pdf = Pdf::loadView('pdf.suppression-note-etudiant-pdf', ['data' => $validatedData])
            ->setPaper('a4', 'portrait');

    return $pdf->download('suppression_note_etudiant_updated.pdf');

    // Option 2: Redirect back with a success message if you don't need to re-generate the PDF.
    // return redirect()->back()->with('success', 'Demande mise à jour avec succès.');
}

}
