<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnnulationInscriptionRequest;
use App\Models\AnnulationInscription; // Update the model name here
use PDF;

class AnnulationInscriptionAnneeAnterieureController extends Controller
{
    /**
     * Display the annulment form.
     */
    public function showForm()
    {
        return view('annulation-inscription-annee-anterieure');
    }

    // Kept for the existing annulation.inscription.edit route; same behaviour as update().
    public function edit(AnnulationInscriptionRequest $request, $id)
    {
        return $this->update($request, $id);
    }

    public function update(AnnulationInscriptionRequest $request, $id)
    {
        $demand = AnnulationInscription::findOrFail($id);
        $this->authorizeOwner($demand);

        $validatedData = $request->validated();

        // An edited demand goes back to "En attente" for review.
        $demand->update([
            'etablissement'     => $validatedData['etbl'],
            'date_demande'      => $validatedData['dateDM'],
            'cycle'             => $validatedData['typ'],
            'filiere'           => $validatedData['flr'],
            'annee_inscription' => $validatedData['aneINS'],
            'raison_retard'     => $validatedData['mtf'],
            'students'          => $validatedData['students'],
            'statut'            => 'En attente',
        ]);

        // Generate the PDF
        $pdf = PDF::loadView('pdf.annulation-inscription-annee-anterieure-pdf', ['data' => $validatedData])
                  ->setPaper('a4', 'portrait');

        // Return the download
        return $pdf->download('Demande_Modifiee_Annulation_Inscription.pdf');
    }

    /**
     * Generate the PDF for the annulment request.
     */
    public function generatePDF(AnnulationInscriptionRequest $request)
    {
        $validatedData = $request->validated();

        // Save the annulment request record to the database.
        AnnulationInscription::create([
            'user_id'           => auth()->id(),
            'user_email'        => auth()->user()->email,
            'user_name'         => auth()->user()->name,
            'etablissement'     => $validatedData['etbl'],
            'date_demande'      => $validatedData['dateDM'],
            'cycle'             => $validatedData['typ'],
            'filiere'           => $validatedData['flr'],
            'annee_inscription' => $validatedData['aneINS'],
            'raison_retard'     => $validatedData['mtf'], // In this context, the annulment reason.
            'students'          => $validatedData['students'],
            'nom_demande'       => "Demande d'annulation d'inscription administrative à une année antérieure",
            'statut'            => 'En attente',
        ]);

        // Generate the PDF using the validated data.
        $pdf = PDF::loadView('pdf.annulation-inscription-annee-anterieure-pdf', ['data' => $validatedData])
                  ->setPaper('a4', 'portrait');

        // Return the generated PDF as a download.
        return $pdf->download('Demande_Annulation_Inscription_Annee_Anterieure.pdf');
    }

    public function show($id)
    {
        $demand = AnnulationInscription::findOrFail($id);
        $this->authorizeOwner($demand);
        return view('annulation-inscription.show', compact('demand'));
    }
}
