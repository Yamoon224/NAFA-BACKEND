<?php

namespace App\Services;

use App\Models\Bulletin;
use App\Models\Devis;
use App\Models\ElementPaie;
use App\Models\Facture;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfGenerationService
{
    public function genererDevis(Devis $devis): Devis
    {
        $devis->loadMissing(['client', 'lignes', 'entreprise']);

        $pdf = Pdf::loadView('pdf.devis', [
            'devis' => $devis,
            'entreprise' => $devis->entreprise,
        ]);

        $nomFichier = $devis->numero ?? "BROUILLON-{$devis->id}";
        $chemin = "entreprises/{$devis->entreprise_id}/devis/{$nomFichier}.pdf";
        Storage::disk('local')->put($chemin, $pdf->output());

        $devis->update(['chemin_fichier' => $chemin, 'genere_le' => now()]);

        return $devis;
    }

    public function genererFacture(Facture $facture): Facture
    {
        $facture->loadMissing(['client', 'lignes', 'entreprise', 'factureOrigine']);

        $pdf = Pdf::loadView('pdf.facture', [
            'facture' => $facture,
            'entreprise' => $facture->entreprise,
        ]);

        $nomFichier = $facture->numero ?? "BROUILLON-{$facture->id}";
        $chemin = "entreprises/{$facture->entreprise_id}/factures/{$nomFichier}.pdf";
        Storage::disk('local')->put($chemin, $pdf->output());

        $facture->update(['chemin_fichier' => $chemin, 'genere_le' => now()]);

        return $facture;
    }

    public function genererBulletin(Bulletin $bulletin): Bulletin
    {
        $bulletin->loadMissing(['employe.poste', 'employe.departement', 'entreprise']);

        $elements = ElementPaie::where('employe_id', $bulletin->employe_id)
            ->where('periode', $bulletin->periode)
            ->get();

        $pdf = Pdf::loadView('pdf.bulletin', [
            'bulletin' => $bulletin,
            'employe' => $bulletin->employe,
            'entreprise' => $bulletin->entreprise,
            'elements' => $elements,
        ]);

        $chemin = "entreprises/{$bulletin->entreprise_id}/bulletins/{$bulletin->employe_id}-{$bulletin->periode}.pdf";
        Storage::disk('local')->put($chemin, $pdf->output());

        $bulletin->update(['chemin_fichier' => $chemin, 'genere_le' => now()]);

        return $bulletin;
    }
}
