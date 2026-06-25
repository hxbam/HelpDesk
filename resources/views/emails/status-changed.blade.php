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
            background: #059669; 
            color: white; 
            padding: 2rem; 
            text-align: center; 
        }
        .content { 
            padding: 2rem; 
        }
        .status-box { 
            background: #f0fdf4; 
            padding: 1rem; 
            border-radius: 8px; 
            margin: 1rem 0; 
            text-align: center; 
        }
        .status-old { 
            text-decoration: line-through; 
            color: #9ca3af; 
        }
        .status-new { 
            font-weight: bold; 
            color: #059669; 
            font-size: 1.2rem; 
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
            <h1> Statut Modifié</h1>
            <p>Le statut de votre ticket a été mis à jour</p>
        </div>
        <div class="content">
            <p>Bonjour,</p>
            <p>Le statut de votre ticket <strong>"{{ $ticket->title }}"</strong> a été modifié.</p>
            
            <div class="status-box">
                <p style="margin: 0;">Statut précédent : <span class="status-old">{{ $oldStatus }}</span></p>
                <p style="margin: 0.5rem 0;">↓</p>
                <p style="margin: 0;">Nouveau statut : <span class="status-new">{{ $newStatus }}</span></p>
            </div>
            
            <p><strong>Description du ticket :</strong><br>{{ $ticket->description }}</p>
        </div>
        <div class="footer">
            <p>HelpDesk System - Notification automatique</p>
        </div>
    </div>
</body>
</html>