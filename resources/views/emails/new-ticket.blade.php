<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f4f4; 
            margin: 0; 
            padding: 20px; 
        }
        .container { 
            max-width: 600px; 
            margin: 0 auto; 
            background: white; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        .header { 
            background: #2563eb; 
            color: white; 
            padding: 2rem; 
            text-align: center; 
        }
        .content { 
            padding: 2rem; 
        }
        .ticket-info { 
            background: #f9fafb; 
            padding: 1rem; 
            border-radius: 8px; 
            margin: 1rem 0; 
        }
        .badge { 
            display: inline-block; 
            padding: 0.25rem 0.75rem; 
            border-radius: 99px; 
            font-size: 0.875rem; 
            font-weight: 600; 
        }
        .badge-priority { 
            background: #fef9c3; 
            color: #854d0e; 
        }
        .footer { 
            background: #f3f4f6; 
            padding: 1rem; 
            text-align: center; 
            color: #6b7280; 
            font-size: 0.875rem; 
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Nouveau Ticket</h1>
            <p>Un nouveau ticket a été créé</p>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Un nouveau ticket d'assistance a été créé par <strong>{{ $ticket->user->name }}</strong>.</p>
            
            <div class="ticket-info">
                <h3 style="margin-top: 0;">{{ $ticket->title }}</h3>
                <p><strong>Description :</strong><br>{{ $ticket->description }}</p>
                <p>
                    <span class="badge badge-priority">
                        @if($ticket->priority === 'low')
                            🟢 Basse
                        @elseif($ticket->priority === 'medium')
                            🟡 Moyenne
                        @else
                            🔴 Haute
                        @endif
                    </span>
                </p>
                <p><strong>Date de création :</strong> {{ $ticket->created_at->format('d/m/Y à H:i') }}</p>
            </div>
            
            <p>Pour consulter ce ticket, connectez-vous au dashboard.</p>
        </div>
        <div class="footer">
            <p>HelpDesk System - Notification automatique</p>
        </div>
    </div>
</body>
</html>