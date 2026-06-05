<?php
require_once 'connexion.php';

$message = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $contact = trim($_POST['contact']);
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Vérification basique
    if ($password !== $confirm_password) {
        $message = "Erreur : Les deux mots de passe ne correspondent pas.";
        $status = "error";
    } else {
        try {
            // Vérifier si le login existe déjà
            $stmt = $pdo->prepare("SELECT id_user FROM utilisateur WHERE login = ?");
            $stmt->execute([$login]);
            
            if ($stmt->fetch()) {
                $message = "Erreur : Ce nom d'utilisateur (Login) est déjà utilisé.";
                $status = "error";
            } else {
                // Hachage sécurisé du mot de passe
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                // Insertion dans la base de données
                $insert = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, contact, login, password) VALUES (?, ?, ?, ?, ?)");
                $insert->execute([$nom, $prenom, $contact, $login, $password_hash]);

                $message = "Inscription réussie ! Vous allez être redirigé vers la page de connexion.";
                $status = "success";
                
                // Redirection automatique après 3 secondes
                header("refresh:3;url=index.php");
            }
        } catch (PDOException $e) {
            $message = "Erreur lors de l'inscription : " . $e->getMessage();
            $status = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Inscription</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .register-container { background-color: #ffffff; width: 100%; max-width: 500px; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #16a34a; }
        .title { text-align: center; margin-bottom: 10px; color: #1e293b; font-size: 26px; font-weight: bold; }
        .subtitle { text-align: center; color: #64748b; font-size: 14px; margin-bottom: 25px; }
        
        /* Alert Boxes */
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 500; text-align: center; }
        .alert.error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert.success { background-color: #dcfce7; color: #16a34a; border: 1px solid #86efac; }

        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #475569; font-size: 14px; }
        .form-control { width: 100%; padding: 11px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; }
        .form-control:focus { outline: none; border-color: #16a34a; }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        .btn-register { width: 100%; background-color: #16a34a; color: white; border: none; padding: 12px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        .btn-register:hover { background-color: #15803d; }
        .footer-links { text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
        .footer-links a { color: #16a34a; text-decoration: none; font-weight: 600; }
        .footer-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="register-container">
        <div class="title">Demande d'Inscription</div>
        <div class="subtitle">Créez votre compte utilisateur pour Ana Platform</div>
        
        <?php if (!empty($message)): ?>
            <div class="alert <?php echo $status; ?>"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <form action="inscription.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label for="contact">Contact (Téléphone)</label>
                <input type="tel" id="contact" name="contact" class="form-control" placeholder="Ex: 61000000" required>
            </div>

            <div class="form-group">
                <label for="login">Nom d'utilisateur (Login)</label>
                <input type="text" id="login" name="login" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe (Password)</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmer le mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn-register">Valider l'inscription</button>
        </form>
        
        <div class="footer-links">
            Vous avez déjà un compte ? <a href="index.php">Se connecter</a>
        </div>
    </div>

</body>
</html>