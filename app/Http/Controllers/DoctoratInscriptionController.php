<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Google\Service\Docs;
use Google\Service\Drive;
use App\Models\DoctoratInscription;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreDoctoratInscriptionRequest;

class DoctoratInscriptionController extends Controller
{
    public function store(StoreDoctoratInscriptionRequest $request)
    {
        $data = $request->validated();

        $pdfContent = $this->generatePdf($data);

        // Saved only once the PDF exists, so a Google API failure does not leave a
        // record the user cannot see and will submit again.
        $user = Auth::user();
        DoctoratInscription::create(array_merge($data, [
            'user_id'    => $user->id,
            'user_email' => $user->email,
            'user_name'  => $user->name,
        ]));

        // Sent from memory: the PDF holds personal data and must not stay on disk.
        return response($pdfContent, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="demande_inscription_doctorat.pdf"',
        ]);
    }

    /**
     * Fills the Google Docs template with the request data and exports it as PDF.
     */
    protected function generatePdf(array $data): string
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('google-docs-key.json'));
        $client->addScope([Docs::DOCUMENTS, Drive::DRIVE]);

        $docsService = new Docs($client);
        $driveService = new Drive($client);

        // ID of your Google Docs template
        $templateId = '1m4oOB_VWoe1z97C5_pwZKB5XGx5JOYgmU9RjsZnrI2E';

        $copiedFile = $driveService->files->copy($templateId, new \Google\Service\Drive\DriveFile([
            'name' => 'Doctorat Inscription - ' . time(),
        ]));
        $documentId = $copiedFile->id;

        try {
            $placeholders = [
                '{{etbl}}'       => $data['etbl'],
                '{{ced}}'        => $data['ced'],
                '{{dateDM}}'     => $data['dateDM'],
                '{{nomPrenom}}'  => $data['nomPrenom'],
                '{{date1INS}}'   => $data['date1Ins'],
                '{{cin}}'        => $data['CIN'],
                '{{cne}}'        => $data['CNE'],
                '{{tes}}'        => $data['tel'],
                '{{email}}'      => $data['email'],
                '{{napogge}}'    => $data['NumApogee'],
                '{{formation}}'  => $data['FormationDoctorale'],
                '{{strtRch}}'    => $data['StructureRecherche'],
                '{{derctThese}}' => $data['DirThese'],
                '{{aneINS}}'     => $data['aneINS'],
                '{{nrtDM}}'      => $data['nrtDM'],
                '{{raiso}}'      => $data['mtf'],
            ];

            $requests = [];
            foreach ($placeholders as $placeholder => $replacement) {
                $requests[] = [
                    'replaceAllText' => [
                        'containsText' => [
                            'text' => $placeholder,
                            'matchCase' => true,
                        ],
                        'replaceText' => $replacement,
                    ],
                ];
            }

            $docsService->documents->batchUpdate($documentId, new \Google\Service\Docs\BatchUpdateDocumentRequest([
                'requests' => $requests,
            ]));

            $pdfContent = $driveService->files->export($documentId, 'application/pdf', [
                'alt' => 'media',
            ]);

            return $pdfContent->getBody()->getContents();
        } finally {
            // Always remove the temporary copy, even when the export fails.
            $driveService->files->delete($documentId);
        }
    }

    public function updateStatus(Request $request, $id)
{
    $demand = DoctoratInscription::findOrFail($id);
    $validated = $request->validate(['status' => 'required|in:En attente,Traité,Rejeté']);
    $demand->statut = $validated['status'];
    $demand->save();

    return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
}
public function destroy($id)
{
    $demand = DoctoratInscription::findOrFail($id);
    $demand->delete();

    return redirect()->back()->with('success', 'Demande supprimée avec succès.');
}
}
