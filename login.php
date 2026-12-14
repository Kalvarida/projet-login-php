<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: accueil.php');
    exit;
}

$erreur = $_SESSION['erreur'] ?? null;
$ancienEmail = $_SESSION['ancien_email'] ?? '';
unset($_SESSION['erreur'], $_SESSION['ancien_email']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; margin-top: 80px; background-color: #f4f4f9; }
        form { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .erreur { color: #d9534f; background: #f2dede; padding: 10px; border-radius: 4px; margin-bottom: 10px; font-size: 14px; }
    </style>
</head>
<body>
    <form action="traitement.php" method="POST">
        <h2>Se connecter</h2>

        <?php if ($erreur): ?>
            <div class="erreur"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required value="<?= htmlspecialchars($ancienEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="test@exemple.com">

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required placeholder="password123">

        <button type="submit">Connexion</button>
    </form>
</body>
</html>
