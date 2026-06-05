<?php
// ÉTAPE 1 : On importe le fichier de connexion ici !
require_once 'connexion.php';

try {
    // ÉTAPE 2 : On fait la requête pour récupérer les articles de la base
    $requete = $pdo->query("SELECT id_article, designation, prix, categorie FROM article");
    $articles = $requete->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des articles : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Liste des Articles</title>
    <style>
        /* (Le style CSS reste exactement le même que tout à l'heure) */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: sans-serif; }
        body { background-color: #f4f6f9; color: #333; padding: 30px; }
        .container { max-width: 1000px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .header-box { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 30px; }
        .btn-back { display: inline-block; background-color: #64748b; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 5px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f1f5f9; color: #1e293b; text-transform: uppercase; font-size: 13px; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; background-color: #e0f2fe; color: #0369a1; }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="header-box">
            <h1>Catalogue des Articles (Dynamique)</h1>
            <a href="accueil.php" class="btn-back">← Retour à l'accueil</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>id_article</th>
                    <th>désignation</th>
                    <th class="text-right">prix (FCFA)</th>
                    <th>catégorie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($article['id_article']); ?></strong></td>
                    <td><?php echo htmlspecialchars($article['designation']); ?></td>
                    <td class="text-right"><?php echo number_format($article['prix'], 2, ',', ' '); ?></td>
                    <td><span class="badge"><?php echo htmlspecialchars($article['categorie']); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>

</body>
</html>