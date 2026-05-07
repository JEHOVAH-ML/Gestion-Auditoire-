<?php
session_start();

if (isset($_SESSION["connecte"]) && $_SESSION["connecte"] === true) {
    header("Location: index.php");
    exit();
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $code_2fa = trim($_POST["code_2fa"] ?? "");
    $empreinte = trim($_POST["empreinte_validee"] ?? "0");

    /* Identifiants de démonstration académique
       Utilisateur : admin | Mot de passe : admin123 | Code 2FA : 123456
       Le lecteur d’empreinte est simulé côté interface pour le TP.
    */
    if ($username === "admin" && $password === "admin123" && $code_2fa === "123456" && $empreinte === "1") {
        $_SESSION["connecte"] = true;
        $_SESSION["utilisateur"] = $username;
        header("Location: index.php");
        exit();
    } else {
        $erreur = "Authentification refusée. Vérifiez l'identifiant, le mot de passe, le code 2FA et l'empreinte.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - SGA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<section class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <div class="fingerprint-circle" id="fingerprintBox">
                <svg viewBox="0 0 24 24"><path d="M12 2a7 7 0 0 0-7 7v2h2V9a5 5 0 0 1 10 0v2h2V9a7 7 0 0 0-7-7zm0 4a3 3 0 0 0-3 3v3c0 3.5-1.2 5.5-2.5 7.3l1.6 1.2C9.7 18.3 11 15.8 11 12V9a1 1 0 0 1 2 0v3c0 4.6-1.6 7.2-3.4 9.5l1.6 1.2C13.2 20.1 15 17.1 15 12V9a3 3 0 0 0-3-3zm-6.7 7.5C5 15.4 4.4 16.9 3.4 18.4l1.7 1.1c1.1-1.7 1.8-3.5 2.2-5.6l-2-.4zm13.4 0-2 .4c.4 2.1 1.1 3.9 2.2 5.6l1.7-1.1c-1-1.5-1.6-3-1.9-4.9z"/></svg>
            </div>
            <h1>Système de Gestion des Auditoires</h1>
            <p>Connexion sécurisée avec double authentification</p>
        </div>

        <?php if ($erreur != "") { ?>
            <div class="message erreur login-error"><span>✖</span><span><?php echo htmlspecialchars($erreur); ?></span></div>
        <?php } ?>

        <form method="post" class="login-form" id="loginForm">
            <label>Identifiant</label>
            <input type="text" name="username" placeholder="Ex : admin" required>

            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="Ex : admin123" required>

            <label>Code de vérification 2FA</label>
            <input type="text" name="code_2fa" maxlength="6" placeholder="Ex : 123456" required>

            <input type="hidden" name="empreinte_validee" id="empreinte_validee" value="0">

            <button type="button" class="fingerprint-btn" id="fingerprintBtn">◉ Vérifier l'empreinte digitale</button>
            <p class="fingerprint-status" id="fingerprintStatus">Empreinte non vérifiée</p>

            <button type="submit" class="btn-primary login-submit">✓ Se connecter</button>
        </form>

        <div class="login-help">
            <strong>Compte de démonstration :</strong><br>
            Identifiant : admin · Mot de passe : admin123 · Code 2FA : 123456
        </div>
    </div>
</section>

<script src="login.js"></script>
</body>
</html>
