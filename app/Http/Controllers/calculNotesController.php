<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CalculNotesRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DemandeCalculNotesAnterieure;

class calculNotesController extends Controller
{
    public function create()
    {
        // Return the Blade view that contains your form
        return view('calcul_note');
    }

    public function store(CalculNotesRequest $request)
    {
        $validatedData = $request->validated();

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
            'statut'              => 'En attente',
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
public function update(CalculNotesRequest $request, $id)
{
    $demand = DemandeCalculNotesAnterieure::findOrFail($id); // use your correct model
    $this->authorizeOwner($demand);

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
        $validated = $request->validate(['status' => 'required|in:En attente,Traité,Rejeté']);
        $demand->statut = $validated['status'];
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
