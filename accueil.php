<?php
session_start();
// Sécurité : si l'utilisateur n'est pas connecté, on le redirige vers la page de connexion
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Accueil</title>
    <style>
        /* --- Style Global --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* --- En-tête avec les trois colonnes (Logos + Titre) --- */
        .header-dash {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            margin-bottom: 30px;
            border-bottom: 4px solid #2563eb;
        }

        .header-logo {
            width: 90px;  /* Ajuste la taille selon tes images */
            height: 90px;
            object-fit: contain;
        }

        .header-text {
            text-align: center;
            flex: 1;
            padding: 0 20px;
        }

        .header-text h1 {
            color: #1e293b;
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 0.5px;
        }

        .header-text p {
            color: #64748b;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Info utilisateur connecté */
        .user-badge {
            background-color: #e0f2fe;
            color: #0369a1;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            margin-top: 5px;
        }

        /* Bouton Déconnexion */
        .btn-logout {
            background-color: #ef4444;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-logout:hover {
            background-color: #dc2626;
        }

        /* --- Grille des Cartes (Dashboard) --- */
        .grid-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background-color: #ffffff;
            padding: 25px 20px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            color: #333;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
            border-top: 4px solid #cbd5e1;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0,0,0,0.05);
        }

        /* Couleurs personnalisées par carte */
        .card-user { border-top-color: #f59e0b; }
        .card-article { border-top-color: #10b981; }
        .card-client { border-top-color: #6366f1; }
        .card-vente { border-top-color: #ec4899; }

        .card h3 {
            color: #1e293b;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            font-size: 13px;
        }

        /* --- Zone Action Grosse Carte --- */
        .action-zone {
            display: block;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
            transition: opacity 0.2s;
        }

        .action-zone:hover {
            opacity: 0.95;
        }

        .action-zone h2 {
            font-size: 22px;
            margin-bottom: 8px;
        }

        .action-zone p {
            font-size: 14px;
            color: #bfdbfe;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-dash">
            <img src="images/logo_uac.png" alt="Logo UAC" class="header-logo">
            
            <div class="header-text">
                <h1>Bienvenue dans Ana Platform</h1>
                <p>Système de Gestion Commerciale (UAC / ENEAM)</p>
                <div class="user-badge">
                    Connecté : <?php echo htmlspecialchars($_SESSION['user_prenom'] . ' ' . $_SESSION['user_nom']); ?>
                </div>
            </div>
            
            <img src="images/logo_eneam.png" alt="Logo ENEAM" class="header-logo">
        </div>

        <div class="grid-menu">
            
            <a href="listeuser.php" class="card card-user">
                <h3>Liste Utilisateurs</h3>
                <p>Voir le personnel autorisé</p>
            </a>

            <a href="voirarticle.php" class="card card-article">
                <h3>Liste Articles</h3>
                <p>Consulter le catalogue produits</p>
            </a>

            <a href="voirclient.php" class="card card-client">
                <h3>Liste Clients</h3>
                <p>Gérer le fichier client</p>
            </a>

            <a href="listvente.php" class="card card-vente">
                <h3>Liste Ventes</h3>
                <p>Historique des commandes</p>
            </a>

        </div>

        <a href="effectuer_vente.php" class="action-zone">
            <h2>Effectuer une Vente</h2>
            <p>Cliquez ici pour enregistrer une nouvelle facture ou transaction client</p>
        </a>

        <div style="text-align: center; margin-top: 30px;">
            <a href="logout.php" class="btn-logout">Se déconnecter de la session</a>
        </div>

    </div>

</body>
</html>