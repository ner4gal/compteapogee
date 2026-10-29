<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DemandeCalculNotesAnterieure;

class calculNotesController extends Controller
{
    public function create()
    {
        // Return the Blade view that contains your form
        return view('calcul_note');
    }

    public function store(Request $request)
    {
        // Validate the incoming request data.
        $validatedData = $request->validate([
            'etbl'           => 'required|string', // Institution from form select
            'dateDM'         => 'required|date',   // Date of Request
            'NomPrenomETD'   => 'required|string', // Name & Surname
            'NumETD'         => 'required|string', // APOGEE Number
            'cycle'          => 'required|string', // Cycle
            'filiere'        => 'required|string', // Filière
            'AnneeCon'       => 'required|string', // Academic Year (Année concernée)
            'semesters'      => 'required|array|min:1',  // Semesters checkboxes
            'semesters.*'    => 'required|string', // each semester must be a string
            'mtf'       => 'required', // Reason for request
            'statut'    => 'sometimes|string',
        ]);

        // Get the authenticated user
        $user = auth()->user();

        // Map the form fields to the database fields
        $dataToStore = [
            'user_id'             => $user->id,
            'user_email'          => $user->email,
            'user_name'           => $user->name,
            'etablissement'       => $validatedData['etbl'],
            'date_demande'        => $validatedData['dateDM'],
            'NomPrenomETD'        => $validatedData['NomPrenomETD'],
            'NumETD'              => $validatedData['NumETD'],
            'cycle'               => $validatedData['cycle'],
            'filiere'             => $validatedData['filiere'],
            'annee_universitaire' => $validatedData['AnneeCon'],
            'semesters'           => $validatedData['semesters'], // the model's array cast serializes it
            'Raison'              => $validatedData['mtf'], // ← this is what was missing in your insert
            'statut'              => $request->input('statut', 'En attente'),
        ];
        

        // Create the record in the database
        DemandeCalculNotesAnterieure::create($dataToStore);

        // Optionally, generate a PDF using the validated data.
        $pdf = Pdf::loadView('pdf.demande_calcul_notes_pdf', ['data' => $validatedData])
                  ->setPaper('a4', 'portrait');

        // Return the PDF as a download.
        return $pdf->download('Demande_Calcul_Notes.pdf');
    }
    public function show($id)
{
    $demand = DemandeCalculNotesAnterieure::findOrFail($id);
    $this->authorizeOwner($demand);
    return view('calcul-notes.show', compact('demand'));
}
public function update(Request $request, $id)
{
    $demand = DemandeCalculNotesAnterieure::findOrFail($id); // use your correct model
    $this->authorizeOwner($demand);

    $request->validate([
        'etbl' => 'required',
        'dateDM' => 'required|date',
        'NomPrenomETD' => 'required',
        'NumETD' => 'required',
        'cycle' => 'required',
        'filiere' => 'required',
        'AnneeCon' => 'required',
        'semesters' => 'required|array|min:1',
    ]);


    $demand->update([
        'etablissement' => $request->etbl,
        'date_demande' => $request->dateDM,
        'NomPrenomETD' => $request->NomPrenomETD,
        'NumETD' => $request->NumETD,
        'cycle' => $request->cycle,
        'filiere' => $request->filiere,
        'annee_universitaire' => $request->AnneeCon,
        'semesters' => $request->semesters,
    ]);

    // The PDF view reads the form field names, not the model attributes.
    $pdfData = $request->only(['etbl', 'dateDM', 'NomPrenomETD', 'NumETD', 'cycle', 'filiere', 'AnneeCon', 'semesters']);
    $pdfData['mtf'] = $demand->Raison;
    $pdfData['statut'] = $demand->statut;

    // PDF
    $pdf = PDF::loadView('pdf.demande_calcul_notes_pdf', ['data' => $pdfData])->setPaper('a4', 'portrait');
    return $pdf->download('calcul_notes.pdf');
}
public function updateStatus(Request $request, $id)
    {
        $demand = DemandeCalculNotesAnterieure::findOrFail($id);
        $demand->statut = $request->input('status');
        $demand->save();

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }
    public function destroy($id)
    {
        $demand = DemandeCalculNotesAnterieure::findOrFail($id);
        $demand->delete();
    
        return redirect()->back()->with('success', 'Demande supprimée avec succès.');
    }
    

}
