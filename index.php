<?php
require_once 'connexion.php';
session_start(); // Permet de maintenir l'utilisateur connecté

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    try {
        // Recherche de l'utilisateur par son login
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE login = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Si l'utilisateur existe, on vérifie le mot de passe haché
        if ($user && password_verify($password, $user['password'])) {
            // On stocke les infos utiles dans la session
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            
            // Redirection vers l'accueil
            header("Location: accueil.php");
            exit();
        } else {
            $error_message = "Identifiants incorrects. Veuillez réessayer.";
        }
    } catch (PDOException $e) {
        $error_message = "Erreur technique : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Platform - Connexion</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-container { background-color: #ffffff; width: 100%; max-width: 400px; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid #2563eb; }
        .logo-title { text-align: center; margin-bottom: 10px; color: #1e293b; font-size: 28px; font-weight: bold; }
        .subtitle { text-align: center; color: #64748b; font-size: 14px; margin-bottom: 30px; }
        
        .alert-error { background-color: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #fca5a5; }

        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #475569; font-size: 14px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; }
        .form-control:focus { outline: none; border-color: #2563eb; }
        .btn-login { width: 100%; background-color: #2563eb; color: white; border: none; padding: 12px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; margin-top: 10px; }
        .btn-login:hover { background-color: #1d4ed8; }
        .footer-links { text-align: center; margin-top: 25px; font-size: 14px; color: #64748b; }
        .footer-links a { color: #2563eb; text-decoration: none; font-weight: 600; }
        .footer-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="logo-title">Ana Platform</div>
        <div class="subtitle">Espace d'authentification (ENEAM / UAC)</div>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <form action="index.php" method="POST">
            <div class="form-group">
                <label for="login">Nom d'utilisateur (Login)</label>
                <input type="text" id="login" name="login" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe (Password)</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn-login">Se connecter</button>
        </form>
        
        <div class="footer-links">
            Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
        </div>
    </div>

</body>
</html>