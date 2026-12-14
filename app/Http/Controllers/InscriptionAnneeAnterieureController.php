<?php


namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests\InscriptionAnneeAnterieureRequest;
use App\Models\InscAnneeAnterieure;
use PDF;

class InscriptionAnneeAnterieureController extends Controller
{
    public function showForm()
    {
        return view('inscription-annee-anterieure');
    }

    public function generatePDF(InscriptionAnneeAnterieureRequest $request)
    {
    $validatedData = $request->validated();
     // Save to DB
     $record = InscAnneeAnterieure::create([
        'user_id' => auth()->id(),
        'user_email'      => auth()->user()->email,
        'user_name'       => auth()->user()->name,
        'etablissement' => $validatedData['etbl'],
        'date_demande' => $validatedData['dateDM'],
        'cycle' => $validatedData['typ'],
        'filiere' => $validatedData['flr'],
        'nature_demande' => $validatedData['nrtDM'],
        'annee_inscription' => $validatedData['aneINS'],
        'raison_retard' => $validatedData['mtf'],
        'students' => $validatedData['students'],
        'nom_demande' => 'Demande d’inscription administrative à une annèe antèrieure',
        'statut'            => 'En attente'
    ]);
    // Generate PDF with A4 format
    $pdf = PDF::loadView('pdf.inscription-annee-anterieure-pdf', ['data' => $validatedData])
              ->setPaper('a4', 'portrait'); // Set A4 size

    return response($pdf->output(), 200)
    ->header('Content-Type', 'application/pdf')
    ->header('Content-Disposition', 'inline; filename="Demande_Inscription_Annee_Anterieure.pdf"');

    }
    public function showInscription($id)
    {
        $demande = InscAnneeAnterieure::findOrFail($id);
        $this->authorizeOwner($demande);
    
    // Ensure students is always an array
    $students = is_string($demande->students) 
        ? json_decode($demande->students, true) 
        : (array)$demande->students;
    
    return view('inscription-annee-anterieure.show', [
        'demande' => $demande,
        'students' => $students
    ]);
        
    }
    public function update(InscriptionAnneeAnterieureRequest $request, $id)
{
    $record = InscAnneeAnterieure::findOrFail($id);
    $this->authorizeOwner($record);

    $validatedData = $request->validated();

    // Update record first (only etablissement and date used to be saved).
    $record->update([
        'etablissement' => $validatedData['etbl'],
        'date_demande' => $validatedData['dateDM'],
        'cycle' => $validatedData['typ'],
        'filiere' => $validatedData['flr'],
        'nature_demande' => $validatedData['nrtDM'],
        'annee_inscription' => $validatedData['aneINS'],
        'raison_retard' => $validatedData['mtf'],
        'students' => $validatedData['students'],
    ]);
    
    // Prepare complete data for PDF
    $pdfData = [
        'etbl' => $record->etablissement,
        'dateDM' => $record->date_demande->format('d/m/Y'),
        'typ' => $record->cycle,
        'flr' => $record->filiere,
        'nrtDM' => $record->nature_demande,
        'aneINS' => $record->annee_inscription,
        'mtf' => $record->raison_retard,
        'students' => $record->students,
        'statut' => $record->statut
    ];
    
    $pdf = PDF::loadView('pdf.inscription-annee-anterieure-pdf', ['data' => $pdfData])
              ->setPaper('a4', 'portrait');
              
    return $pdf->download('Demande_Inscription_Annee_Anterieure_Updated.pdf');
}
public function updateStatus(Request $request, $id)
    {
        $demand = InscAnneeAnterieure::findOrFail($id);
        $validated = $request->validate(['status' => 'required|in:En attente,Traité,Rejeté']);
        $demand->statut = $validated['status'];
        $demand->save();

        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }
}
