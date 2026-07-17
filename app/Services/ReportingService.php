<?php

namespace App\Services;

use App\Models\Article;
use App\Models\CongeAbsence;
use App\Models\Employe;
use App\Models\Facture;
use App\Models\Pointage;
use App\Models\Ticket;
use App\Models\User;

/**
 * Agrège les indicateurs de pilotage par domaine (§5.9). Extrait du
 * contrôleur pour rester testable indépendamment du transport HTTP et
 * réutilisable par les deux points d'accès (JSON, PDF).
 */
class ReportingService
{
    public function peutVoirRh(User $user): bool
    {
        return $user->can('rh.employes.voir');
    }

    public function peutVoirFinance(User $user): bool
    {
        return $user->can('ventes.factures.gerer') || $user->can('cpt.ecritures.voir');
    }

    public function peutVoirAchats(User $user): bool
    {
        return $user->can('achats.stock.voir');
    }

    public function peutVoirSupport(User $user): bool
    {
        return $user->can('support.tickets.voir_tous');
    }

    public function donneesRh(): array
    {
        $effectifTotal = Employe::where('statut', 'actif')->count();

        $presentsAujourdhui = Pointage::whereDate('horodatage', now()->toDateString())
            ->where('type', 'entree')
            ->distinct('employe_id')
            ->count('employe_id');

        $congesEnCours = CongeAbsence::where('statut', 'valide_rh')
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->count();

        $congesEnAttente = CongeAbsence::whereIn('statut', ['soumis', 'valide_manager'])->count();

        return [
            'effectif_total' => $effectifTotal,
            'taux_presence' => $effectifTotal > 0 ? round($presentsAujourdhui / $effectifTotal * 100, 1) : 0,
            'conges_en_cours' => $congesEnCours,
            'conges_en_attente_validation' => $congesEnAttente,
        ];
    }

    public function donneesFinance(): array
    {
        $anneeEnCours = now()->year;

        $chiffreAffaires = Facture::whereIn('statut', ['validee', 'partiellement_payee', 'payee'])
            ->where('type', '!=', 'avoir')
            ->whereYear('date_facture', $anneeEnCours)
            ->sum('montant_ht');

        $encours = Facture::whereIn('statut', ['validee', 'partiellement_payee'])
            ->selectRaw('COALESCE(SUM(montant_ttc - montant_paye), 0) as total')
            ->value('total');

        $facturesEnRetard = Facture::whereIn('statut', ['validee', 'partiellement_payee'])
            ->whereNotNull('date_echeance')
            ->where('date_echeance', '<', now())
            ->count();

        return [
            'chiffre_affaires_annee' => round((float) $chiffreAffaires, 2),
            'encours_clients' => round((float) $encours, 2),
            'factures_en_retard' => $facturesEnRetard,
        ];
    }

    public function donneesAchats(): array
    {
        $articlesSousLeSeuil = Article::whereNotNull('seuil_reapprovisionnement')
            ->whereColumn('stock_actuel', '<', 'seuil_reapprovisionnement')
            ->count();

        return [
            'articles_sous_le_seuil' => $articlesSousLeSeuil,
            'valeur_stock' => round((float) Article::selectRaw('COALESCE(SUM(stock_actuel * prix_achat), 0) as v')->value('v'), 2),
        ];
    }

    public function donneesSupport(): array
    {
        $ticketsOuverts = Ticket::whereIn('statut', ['nouveau', 'en_cours', 'en_attente'])->count();

        $ticketsResolus = Ticket::whereNotNull('resolu_le')->get();
        $tempsMoyenMinutes = $ticketsResolus->isEmpty()
            ? 0
            : (int) round($ticketsResolus->avg(fn (Ticket $t) => $t->ouvert_le->diffInMinutes($t->resolu_le)));

        return [
            'tickets_ouverts' => $ticketsOuverts,
            'tickets_en_retard' => Ticket::whereIn('statut', ['nouveau', 'en_cours'])->get()->filter->estEnRetard()->count(),
            'temps_moyen_resolution_minutes' => $tempsMoyenMinutes,
        ];
    }

    /**
     * Sections accessibles à cet utilisateur, pour le rapport consolidé.
     */
    public function sectionsAccessibles(User $user): array
    {
        $sections = [];

        if ($this->peutVoirRh($user)) {
            $sections['rh'] = $this->donneesRh();
        }
        if ($this->peutVoirFinance($user)) {
            $sections['finance'] = $this->donneesFinance();
        }
        if ($this->peutVoirAchats($user)) {
            $sections['achats'] = $this->donneesAchats();
        }
        if ($this->peutVoirSupport($user)) {
            $sections['support'] = $this->donneesSupport();
        }

        return $sections;
    }
}
