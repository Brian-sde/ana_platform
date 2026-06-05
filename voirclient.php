<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Liste des Clients</title>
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

        /* Style pour les valeurs manquantes (NULL) */
        .text-null {
            color: #94a3b8;
            font-style: italic;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-box">
            <h1>Répertoire des Clients</h1>
            <a href="accueil.php" class="btn-back">← Retour à l'accueil</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>id_client</th>
                    <th>nom</th>
                    <th>prénom</th>
                    <th>âge</th>
                    <th>adresse</th>
                    <th>ville</th>
                    <th>mail</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1</strong></td>
                    <td>Marti</td>
                    <td>Jean</td>
                    <td>36</td>
                    <td>5 av. Einstein</td>
                    <td>Orléans</td>
                    <td>mart@marti.com</td>
                </tr>
                <tr>
                    <td><strong>2</strong></td>
                    <td>Rapp</td>
                    <td>Paul</td>
                    <td>44</td>
                    <td>32 av. Foch</td>
                    <td>Paris</td>
                    <td>rapp@libert.com</td>
                </tr>
                <tr>
                    <td><strong>3</strong></td>
                    <td>Devos</td>
                    <td>Marie</td>
                    <td>18</td>
                    <td>75 bd Hochimin</td>
                    <td>Lille</td>
                    <td>grav@waladoo.fr</td>
                </tr>
                <tr>
                    <td><strong>4</strong></td>
                    <td>Hochon</td>
                    <td>Paul</td>
                    <td>22</td>
                    <td>33 rue Tsétsé</td>
                    <td>Chartres</td>
                    <td>hoch@fiscali.fr</td>
                </tr>
                <tr>
                    <td><strong>5</strong></td>
                    <td>Grave</td>
                    <td>Nuyen</td>
                    <td>18</td>
                    <td>75 bd Hochimin</td>
                    <td>Lille</td>
                    <td>grav@waladoo.fr</td>
                </tr>
                <tr>
                    <td><strong>6</strong></td>
                    <td>Hachette</td>
                    <td>Jeanne</td>
                    <td>45</td>
                    <td>60 rue d'Amiens</td>
                    <td>Versailles</td>
                    <td><span class="text-null">Non renseigné</span></td>
                </tr>
                <tr>
                    <td><strong>7</strong></td>
                    <td>Marti</td>
                    <td>Pierre</td>
                    <td>25</td>
                    <td>4 av. Henri</td>
                    <td>Paris</td>
                    <td>martin7@fiscali.fr</td>
                </tr>
                <tr>
                    <td><strong>8</strong></td>
                    <td>Mac Neal</td>
                    <td>John</td>
                    <td>52</td>
                    <td>89 rue Diana</td>
                    <td>Lyon</td>
                    <td>mac@freez.fr</td>
                </tr>
                <tr>
                    <td><strong>9</strong></td>
                    <td>Basile</td>
                    <td>Did</td>
                    <td>37</td>
                    <td>26 rue Gallas</td>
                    <td>Nantes</td>
                    <td>bas@walabi.com</td>
                </tr>
                <tr>
                    <td><strong>10</strong></td>
                    <td>Darc</td>
                    <td>Jeanne</td>
                    <td>19</td>
                    <td>9 av. d'Orléans</td>
                    <td>Paris</td>
                    <td><span class="text-null">Non renseigné</span></td>
                </tr>
                <tr>
                    <td><strong>11</strong></td>
                    <td>Gaté</td>
                    <td>Bill</td>
                    <td>45</td>
                    <td>9 bd des Bugs</td>
                    <td>Lyon</td>
                    <td>bill@microhard.be</td>
                </tr>
            </tbody>
        </table>

    </div>

</body>
</html>