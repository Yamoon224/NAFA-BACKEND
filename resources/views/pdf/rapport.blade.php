<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Rapport</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937; }
        .header { margin-bottom: 32px; }
        .entreprise { font-size: 16px; font-weight: bold; }
        .titre { font-size: 22px; font-weight: bold; color: #1e3a8a; }
        .sous-titre { color: #6b7280; }
        .section { margin-top: 24px; page-break-inside: avoid; }
        .section h3 { color: #1e3a8a; border-bottom: 2px solid #1e3a8a; padding-bottom: 4px; }
        table.indicateurs { width: 100%; border-collapse: collapse; margin-top: 8px; }
        table.indicateurs td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
        table.indicateurs td.valeur { text-align: right; font-weight: bold; }
        .footer { margin-top: 48px; font-size: 10px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="entreprise">{{ $entreprise->raison_sociale ?? '' }}</div>
        <div class="titre">Rapport de pilotage</div>
        <div class="sous-titre">Généré le {{ now()->format('d/m/Y à H:i') }}</div>
    </div>

    @if(isset($sections['rh']))
        <div class="section">
            <h3>Ressources Humaines</h3>
            <table class="indicateurs">
                <tr><td>Effectif total</td><td class="valeur">{{ $sections['rh']['effectif_total'] }}</td></tr>
                <tr><td>Taux de présence (aujourd'hui)</td><td class="valeur">{{ $sections['rh']['taux_presence'] }} %</td></tr>
                <tr><td>Congés en cours</td><td class="valeur">{{ $sections['rh']['conges_en_cours'] }}</td></tr>
                <tr><td>Congés en attente de validation</td><td class="valeur">{{ $sections['rh']['conges_en_attente_validation'] }}</td></tr>
            </table>
        </div>
    @endif

    @if(isset($sections['finance']))
        <div class="section">
            <h3>Finance</h3>
            <table class="indicateurs">
                <tr><td>Chiffre d'affaires (année en cours)</td><td class="valeur">{{ number_format($sections['finance']['chiffre_affaires_annee'], 2, ',', ' ') }}</td></tr>
                <tr><td>Encours clients</td><td class="valeur">{{ number_format($sections['finance']['encours_clients'], 2, ',', ' ') }}</td></tr>
                <tr><td>Factures en retard</td><td class="valeur">{{ $sections['finance']['factures_en_retard'] }}</td></tr>
            </table>
        </div>
    @endif

    @if(isset($sections['achats']))
        <div class="section">
            <h3>Achats</h3>
            <table class="indicateurs">
                <tr><td>Articles sous le seuil de réapprovisionnement</td><td class="valeur">{{ $sections['achats']['articles_sous_le_seuil'] }}</td></tr>
                <tr><td>Valeur du stock</td><td class="valeur">{{ number_format($sections['achats']['valeur_stock'], 2, ',', ' ') }}</td></tr>
            </table>
        </div>
    @endif

    @if(isset($sections['support']))
        <div class="section">
            <h3>Support</h3>
            <table class="indicateurs">
                <tr><td>Tickets ouverts</td><td class="valeur">{{ $sections['support']['tickets_ouverts'] }}</td></tr>
                <tr><td>Tickets en retard</td><td class="valeur">{{ $sections['support']['tickets_en_retard'] }}</td></tr>
                <tr><td>Temps moyen de résolution</td><td class="valeur">{{ $sections['support']['temps_moyen_resolution_minutes'] }} min</td></tr>
            </table>
        </div>
    @endif

    @if(empty($sections))
        <p>Aucune section accessible avec vos permissions actuelles.</p>
    @endif

    <div class="footer">
        Document généré par Nafa ERP.
    </div>
</body>
</html>
