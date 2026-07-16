<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Bulletin {{ $bulletin->periode }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1f2937; }
        .header { display: flex; justify-content: space-between; margin-bottom: 32px; }
        .entreprise { font-size: 16px; font-weight: bold; }
        .titre { font-size: 22px; font-weight: bold; color: #1e3a8a; text-align: right; }
        table.meta { width: 100%; margin-bottom: 24px; }
        table.meta td { vertical-align: top; padding: 4px 0; }
        .bloc-employe { background: #f3f4f6; padding: 12px; border-radius: 6px; }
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
                @if($entreprise->identifiant_legal) {{ $entreprise->identifiant_legal }} @endif
            </span>
        </div>
        <div>
            <div class="titre">BULLETIN DE PAIE</div>
            <div style="text-align: right; color: #6b7280;">{{ $bulletin->periode }}</div>
        </div>
    </div>

    <table class="meta">
        <tr>
            <td width="100%">
                <div class="bloc-employe">
                    <strong>{{ $employe->nomComplet() }}</strong><br>
                    Matricule : {{ $employe->matricule }}<br>
                    @if($employe->poste) Poste : {{ $employe->poste->nom }}<br> @endif
                    @if($employe->departement) Département : {{ $employe->departement->nom }} @endif
                </div>
            </td>
        </tr>
    </table>

    <table class="lignes">
        <thead>
        <tr>
            <th>Élément</th>
            <th class="montant">Montant</th>
        </tr>
        </thead>
        <tbody>
        @foreach($elements as $element)
            <tr>
                <td>{{ $element->libelle }}</td>
                <td class="montant">{{ number_format((float) $element->montant, 2, ',', ' ') }} {{ $entreprise->devise }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <table class="totaux">
        <tr><td>Salaire brut</td><td class="montant">{{ number_format((float) $bulletin->salaire_brut, 2, ',', ' ') }} {{ $entreprise->devise }}</td></tr>
        <tr><td>Total primes</td><td class="montant">{{ number_format((float) $bulletin->total_primes, 2, ',', ' ') }} {{ $entreprise->devise }}</td></tr>
        <tr><td>Total retenues</td><td class="montant">- {{ number_format((float) $bulletin->total_retenues, 2, ',', ' ') }} {{ $entreprise->devise }}</td></tr>
        <tr class="net"><td>Net à payer</td><td class="montant">{{ number_format((float) $bulletin->salaire_net, 2, ',', ' ') }} {{ $entreprise->devise }}</td></tr>
    </table>

    <div class="footer">
        Document généré par Nafa ERP le {{ now()->format('d/m/Y à H:i') }}.
    </div>
</body>
</html>
