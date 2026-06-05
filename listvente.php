<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Liste des Ventes</title>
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

        /* Alignements numériques */
        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* Style pour les IDs de commande */
        .order-id {
            background-color: #fee2e2;
            color: #991b1b;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }
        
        .total-cell {
            font-weight: 600;
            color: #16a34a;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-box">
            <h1>Historique des Ventes (Lignes de commandes)</h1>
            <a href="accueil.php" class="btn-back">← Retour à l'accueil</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">id_comm</th>
                    <th>id_article</th>
                    <th class="text-center">quantité</th>
                    <th class="text-right">prix_unit (FCFA)</th>
                    <th class="text-right">Total (FCFA)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center"><span class="order-id">1</span></td>
                    <td><strong>CS330</strong></td>
                    <td class="text-center">1</td>
                    <td class="text-right">1 629,00</td>
                    <td class="text-right total-cell">1 629,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">1</span></td>
                    <td><strong>CAS07</strong></td>
                    <td class="text-center">3</td>
                    <td class="text-right">26,90</td>
                    <td class="text-right total-cell">80,70</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">2</span></td>
                    <td><strong>HP497</strong></td>
                    <td class="text-center">2</td>
                    <td class="text-right">1 500,00</td>
                    <td class="text-right total-cell">3 000,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">3</span></td>
                    <td><strong>NIK80</strong></td>
                    <td class="text-center">5</td>
                    <td class="text-right">479,00</td>
                    <td class="text-right total-cell">2 395,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">4</span></td>
                    <td><strong>SOXMP</strong></td>
                    <td class="text-center">3</td>
                    <td class="text-right">2 399,00</td>
                    <td class="text-right total-cell">7 197,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">4</span></td>
                    <td><strong>DVD75</strong></td>
                    <td class="text-center">2</td>
                    <td class="text-right">17,50</td>
                    <td class="text-right total-cell">35,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">5</span></td>
                    <td><strong>CA300</strong></td>
                    <td class="text-center">1</td>
                    <td class="text-right">329,00</td>
                    <td class="text-right total-cell">329,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">6</span></td>
                    <td><strong>CAS07</strong></td>
                    <td class="text-center">3</td>
                    <td class="text-right">26,90</td>
                    <td class="text-right total-cell">80,70</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">6</span></td>
                    <td><strong>CP100</strong></td>
                    <td class="text-center">1</td>
                    <td class="text-right">1 490,00</td>
                    <td class="text-right total-cell">1 490,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">7</span></td>
                    <td><strong>SAX15</strong></td>
                    <td class="text-center">5</td>
                    <td class="text-right">1 999,00</td>
                    <td class="text-right total-cell">9 995,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">8</span></td>
                    <td><strong>SOXMP</strong></td>
                    <td class="text-center">1</td>
                    <td class="text-right">2 399,00</td>
                    <td class="text-right total-cell">2 399,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">8</span></td>
                    <td><strong>CP100</strong></td>
                    <td class="text-center">1</td>
                    <td class="text-right">1 490,00</td>
                    <td class="text-right total-cell">1 490,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">9</span></td>
                    <td><strong>NIK55</strong></td>
                    <td class="text-center">1</td>
                    <td class="text-right">269,00</td>
                    <td class="text-right total-cell">269,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">10</span></td>
                    <td><strong>DEL30</strong></td>
                    <td class="text-center">2</td>
                    <td class="text-right">1715,00</td>
                    <td class="text-right total-cell text-right">3 430,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">10</span></td>
                    <td><strong>SAX15</strong></td>
                    <td class="text-center">1</td>
                    <td class="text-right">1 999,00</td>
                    <td class="text-right total-cell">1 999,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">11</span></td>
                    <td><strong>DVD75</strong></td>
                    <td class="text-center">10</td>
                    <td class="text-right">17,50</td>
                    <td class="text-right total-cell">175,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">12</span></td>
                    <td><strong>CS330</strong></td>
                    <td class="text-center">3</td>
                    <td class="text-right">1 629,00</td>
                    <td class="text-right total-cell">4 887,00</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">12</span></td>
                    <td><strong>CAS07</strong></td>
                    <td class="text-center">4</td>
                    <td class="text-right">26,90</td>
                    <td class="text-right total-cell">107,60</td>
                </tr>
                <tr>
                    <td class="text-center"><span class="order-id">13</span></td>
                    <td><strong>SAX15</strong></td>
                    <td class="text-center">2</td>
                    <td class="text-right">1 999,00</td>
                    <td class="text-right total-cell">3 998,00</td>
                </tr>
            </tbody>
        </table>

    </div>

</body>
</html>