<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de mes données - HelpDesk Pro</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 40px;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #1e40af;
            margin: 0;
            font-size: 28px;
        }
        .header .subtitle {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            background: #eff6ff;
            color: #1e40af;
            padding: 10px 15px;
            font-size: 16px;
            font-weight: bold;
            border-left: 4px solid #2563eb;
            margin-bottom: 15px;
        }
        .info-grid {
            display: table;
            width: 100%;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            padding: 8px 0;
            font-weight: bold;
            color: #64748b;
            width: 40%;
        }
        .info-value {
            display: table-cell;
            padding: 8px 0;
            color: #0f172a;
        }
        .stats {
            display: table;
            width: 100%;
            margin: 20px 0;
        }
        .stat-box {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 15px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #2563eb;
        }
        .stat-label {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th {
            background: #eff6ff;
            color: #1e40af;
            padding: 10px;
            text-align: left;
            font-size: 12px;
            border-bottom: 2px solid #2563eb;
        }
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12px;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-open { background: #dbeafe; color: #1e40af; }
        .badge-progress { background: #f3e8ff; color: #6b21a8; }
        .badge-resolved { background: #dcfce7; color: #166534; }
        .badge-closed { background: #f3f4f6; color: #374151; }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
        }
        .rgpd-notice {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            padding: 10px;
            margin: 20px 0;
            font-size: 11px;
            color: #92400e;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <h1> Rapport de mes données personnelles</h1>
        <div class="subtitle">HelpDesk Pro - Conformément au RGPD (Article 15)</div>
    </div>

    {{-- Informations utilisateur --}}
    <div class="section">
        <div class="section-title">👤 Informations du compte</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nom complet</div>
                <div class="info-value">{{ $user['name'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $user['email'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Rôle</div>
                <div class="info-value">{{ ucfirst($user['role']) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Membre depuis</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($user['created_at'])->format('d/m/Y') }}</div>
            </div>
        </div>
    </div>

    {{-- Statistiques --}}
    <div class="section">
        <div class="section-title"> Statistiques de mes tickets</div>
        <div class="stats">
            <div class="stat-box">
                <div class="stat-number">{{ $total_tickets }}</div>
                <div class="stat-label">Total tickets</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" style="color: #f59e0b;">{{ $open_tickets }}</div>
                <div class="stat-label">En cours</div>
            </div>
            <div class="stat-box">
                <div class="stat-number" style="color: #16a34a;">{{ $resolved_tickets }}</div>
                <div class="stat-label">Résolus</div>
            </div>
        </div>
    </div>

    {{-- Liste des tickets --}}
    <div class="section">
        <div class="section-title"> Mes tickets ({{ $tickets->count() }})</div>
        @if($tickets->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Statut</th>
                    <th>Priorité</th>
                    <th>Créé le</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ Str::limit($ticket->title, 50) }}</td>
                    <td>
                        <span class="badge 
                            {{ $ticket->status == 'open' ? 'badge-open' : '' }}
                            {{ $ticket->status == 'in_progress' ? 'badge-progress' : '' }}
                            {{ $ticket->status == 'resolved' ? 'badge-resolved' : '' }}
                            {{ $ticket->status == 'closed' ? 'badge-closed' : '' }}
                        ">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </td>
                    <td>{{ ucfirst($ticket->priority) }}</td>
                    <td>{{ \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="text-align: center; color: #94a3b8; font-style: italic;">Aucun ticket créé</p>
        @endif
    </div>

    {{-- Historique --}}
    @if($history->count() > 0)
    <div class="section">
        <div class="section-title"> Historique des modifications</div>
        <p style="font-size: 11px; color: #64748b; margin-bottom: 10px;">
            {{ $history->count() }} modification(s) enregistrée(s)
        </p>
    </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <div class="rgpd-notice">
            <strong> Conformité RGPD</strong><br>
            Ce rapport contient toutes vos données personnelles conformément à l'Article 15 du RGPD.<br>
            Généré le {{ $generated_at }} • HelpDesk Pro v1.0.0
        </div>
        <p>Document confidentiel - Usage personnel uniquement</p>
    </div>
</body>
</html>