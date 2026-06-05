<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Effectuer une Vente</title>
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
            max-width: 700px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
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
            font-size: 24px;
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

        /* --- Style du Formulaire --- */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #475569;
            font-size: 15px;
        }

        /* Inputs, Selects et Textarea uniformisés */
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
            color: #333;
            background-color: #fff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Zone côte à côte pour Date et Quantité */
        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        /* --- Boutons d'Action --- */
        .btn-submit {
            display: width;
            width: 100%;
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        .btn-reset {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
            margin-top: 15px;
            transition: color 0.2s;
        }

        .btn-reset:hover {
            color: #1e293b;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-box">
            <h1>Nouvelle Vente</h1>
            <a href="accueil.php" class="btn-back">← Retour</a>
        </div>

        <form action="#" method="POST">
            
            <div class="form-group">
                <label for="client">Sélectionner le client :</label>
                <select id="client" name="id_client" class="form-control" required>
                    <option value="" disabled selected>-- Choisir un client dans la liste --</option>
                    <option value="1">Marti Jean (ID: 1)</option>
                    <option value="2">Rapp Paul (ID: 2)</option>
                    <option value="3">Devos Marie (ID: 3)</option>
                    <option value="4">Hochon Paul (ID: 4)</option>
                    <option value="5">Grave Nuyen (ID: 5)</option>
                    <option value="6">Hachette Jeanne (ID: 6)</option>
                    <option value="7">Marti Pierre (ID: 7)</option>
                    <option value="8">Mac Neal John (ID: 8)</option>
                    <option value="9">Basile Did (ID: 9)</option>
                    <option value="10">Darc Jeanne (ID: 10)</option>
                    <option value="11">Gaté Bill (ID: 11)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="article">Sélectionner l'article :</label>
                <select id="article" name="id_article" class="form-control" required>
                    <option value="" disabled selected>-- Choisir un article dans le catalogue --</option>
                    <option value="CS330">Caméscope Sony DCR-PC330 (1629.00 FCFA)</option>
                    <option value="NIK55">Nikon F55+zoom 28/80 (269.00 FCFA)</option>
                    <option value="NIK80">Nikon F80 (479.00 FCFA)</option>
                    <option value="SOXMP">PC portable Sony Z1-XMP (2399.00 FCFA)</option>
                    <option value="HP497">PC bureau HP497 écran TFT (1500.00 FCFA)</option>
                    <option value="DVD75">DVD vierge par 3 (17.50 FCFA)</option>
                    <option value="CAS07">Cassette DV60 par 5 (26.90 FCFA)</option>
                    <option value="DEL30">Portable Dell X300 (1715.00 FCFA)</option>
                    <option value="CP100">Caméscope Panasonic SV-AV100 (1490.00 FCFA)</option>
                    <option value="SAX15">Portable Samsung X15 XVM (1999.00 FCFA)</option>
                    <option value="CA300">Canon EOS 3000V zoom 28/80 (329.00 FCFA)</option>
                </select>
            </div>

            <div class="form-row">
                
                <div class="form-group">
                    <label for="quantite">Quantité :</label>
                    <input type="number" id="quantite" name="quantite" class="form-control" min="1" value="1" required>
                </div>

                <div class="form-group">
                    <label for="date">Date de facturation :</label>
                    <input type="date" id="date" name="date" class="form-control" value="2026-05-21" required>
                </div>

            </div>

            <button type="submit" class="btn-submit">Enregistrer la transaction</button>
            
            <a href="accueil.php" class="btn-reset">Annuler et vider les champs</a>

        </form>

    </div>

</body>
</html>