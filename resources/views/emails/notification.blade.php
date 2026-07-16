<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ $titre }}</title>
</head>
<body style="font-family: Helvetica, Arial, sans-serif; color: #1f2937; margin: 0; padding: 24px; background: #f3f4f6;">
    <div style="max-width: 480px; margin: 0 auto; background: white; border-radius: 8px; padding: 24px;">
        <p style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">{{ $entrepriseNom }}</p>
        <h2 style="color: #1e3a8a; margin-top: 4px;">{{ $titre }}</h2>
        @if($contenu)
            <p style="font-size: 14px; line-height: 1.6;">{{ $contenu }}</p>
        @endif
        @if($lien)
            <p style="margin-top: 24px;">
                <a href="{{ $lien }}" style="background: #1e3a8a; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 14px;">Consulter</a>
            </p>
        @endif
        <p style="font-size: 11px; color: #9ca3af; margin-top: 32px;">Notification automatique envoyée par Nafa ERP.</p>
    </div>
</body>
</html>
