<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ $facture->numero ?? 'Facture' }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937; }
        .header { display: flex; justify-content: space-between; margin-bottom: 32px; }
        .entreprise { font-size: 16px; font-weight: bold; }
        .titre { font-size: 22px; font-weight: bold; color: #1e3a8a; text-align: right; }
        .numero { text-align: right; color: #6b7280; }
        table.meta { width: 100%; margin-bottom: 24px; }
        table.meta td { vertical-align: top; padding: 4px 0; }
        .bloc-client { background: #f3f4f6; padding: 12px; border-radius: 6px; }
        table.lignes { width: 100%; border-collapse: collapse; margin-top: 16px; }
        table.lignes th { background: #1e3a8a; color: white; text-align: left; padding: 8px; font-size: 11px; }
        table.lignes td { padding: 8px; border-bottom: 1px solid #e5e7eb; }
        .montant { text-align: right; }
        table.totaux { width: 280px; margin-left: auto; margin-top: 16px; }
        table.totaux td { padding: 4px 8px; }
        table.totaux tr.net td { font-weight: bold; font-size: 14px; border-top: 2px solid #1e3a8a; }
        .footer { margin-top: 48px; font-size: 10px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="entreprise">
            {{ $entreprise->raison_sociale }}<br>
            <span style="font-weight: normal; font-size: 11px; color: #6b7280;">
                {{ $entreprise->adresse }}<br>
                @if($entreprise->identifiant_legal) {{ $entreprise->identifiant_legal }}<br> @endif
                @if($entreprise->email) {{ $entreprise->email }} @endif
                @if($entreprise->telephone) · {{ $entreprise->telephone }} @endif
            </span>
        </div>
        <div>
            <div class="titre">
                @if($facture->type === 'avoir') AVOIR @elseif($facture->type === 'proforma') FACTURE PROFORMA @else FACTURE @endif
            </div>
            <div class="numero">{{ $facture->numero }}</div>
            <div class="numero">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</div>
        </div>
    </div>

    <table class="meta">
        <tr>
            <td width="50%">
                <div class="bloc-client">
                    <strong>Client</strong><br>
                    {{ $facture->client->nom }}<br>
                    @if($facture->client->adresse) {{ $facture->client->adresse }}<br> @endif
                    @if($facture->client->identifiant_fiscal) {{ $facture->client->identifiant_fiscal }}<br> @endif
                    @if($facture->client->email) {{ $facture->client->email }} @endif
                </div>
            </td>
            <td width="50%">
                @if($facture->date_echeance)
                    <strong>Échéance</strong> : {{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}
                @endif
                @if($facture->facture_origine_id)
                    <br><strong>Avoir sur facture</strong> : {{ $facture->factureOrigine?->numero }}
                @endif
            </td>
        </tr>
    </table>

    <table class="lignes">
        <thead>
        <tr>
            <th>Désignation</th>
            <th class="montant">Quantité</th>
            <th class="montant">Prix unitaire</th>
            <th class="montant">TVA</th>
            <th class="montant">Total HT</th>
        </tr>
        </thead>
        <tbody>
        @foreach($facture->lignes as $ligne)
            <tr>
                <td>{{ $ligne->libelle }}</td>
                <td class="montant">{{ number_format((float) $ligne->quantite, 2, ',', ' ') }}</td>
                <td class="montant">{{ number_format((float) $ligne->prix_unitaire, 2, ',', ' ') }}</td>
                <td class="montant">{{ number_format((float) $ligne->taux_tva, 2, ',', ' ') }} %</td>
                <td class="montant">{{ number_format((float) $ligne->quantite * (float) $ligne->prix_unitaire, 2, ',', ' ') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totaux">
        <tr><td>Total HT</td><td class="montant">{{ number_format((float) $facture->montant_ht, 2, ',', ' ') }} {{ $entreprise->devise }}</td></tr>
        <tr><td>TVA</td><td class="montant">{{ number_format((float) $facture->montant_tva, 2, ',', ' ') }} {{ $entreprise->devise }}</td></tr>
        <tr class="net"><td>Total TTC</td><td class="montant">{{ number_format((float) $facture->montant_ttc, 2, ',', ' ') }} {{ $entreprise->devise }}</td></tr>
    </table>

    <div class="footer">
        Document généré par Nafa ERP le {{ now()->format('d/m/Y à H:i') }}.
    </div>
</body>
</html>
