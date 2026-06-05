<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Liste des Utilisateurs</title>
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
            max-width: 1000px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        /* --- En-tête de la page --- */
        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .header-box h1 {
            color: #1e293b;
            font-size: 26px;
        }

        /* --- Bouton Retour --- */
        .btn-back {
            display: inline-block;
            background-color: #64748b;
            color: #ffffff;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 5px;
            font-size: 14px;
            transition: background 0.2s;
        }

        .btn-back:hover {
            background-color: #475569;
        }

        /* --- Style du Tableau HTML --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 15px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tr:hover {
            background-color: #f1f5f9;
        }

        /* --- Badges pour les Rôles --- */
        .badge-role {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .admin {
            background-color: #fef3c7;
            color: #d97706;
        }

        .manager {
            background-color: #e0f2fe;
            color: #0284c7;
        }

        .vendeur {
            background-color: #dcfce7;
            color: #16a34a;
        }

        /* --- Badges de Statut --- */
        .status-active {
            color: #16a34a;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-box">
            <h1>Gestion des Utilisateurs</h1>
            <a href="accueil.php" class="btn-back">← Retour à l'accueil</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom d'utilisateur</th>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1</strong></td>
                    <td><code>admin_brian</code></td>
                    <td>MESSAN Brian</td>
                    <td>brian@anaplatform.com</td>
                    <td><span class="badge-role admin">Administrateur</span></td>
                    <td><span class="status-active">● Actif</span></td>
                </tr>
                <tr>
                    <td><strong>2</strong></td>
                    <td><code>alice_m</code></td>
                    <td>GOMEZ Alice</td>
                    <td>alice@anaplatform.com</td>
                    <td><span class="badge-role manager">Gestionnaire</span></td>
                    <td><span class="status-active">● Actif</span></td>
                </tr>
                <tr>
                    <td><strong>3</strong></td>
                    <td><code>vendeur_01</code></td>
                    <td>SOHOU Jean</td>
                    <td>jean@anaplatform.com</td>
                    <td><span class="badge-role vendeur">Vendeur</span></td>
                    <td><span class="status-active">● Actif</span></td>
                </tr>
            </tbody>
        </table>

    </div>

</body>
</html>