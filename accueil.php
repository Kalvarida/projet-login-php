<?php
session_start();

// Si l'utilisateur n'est pas connecté, retour au login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
</head>
<body>
    <h1>Bienvenue, <?= htmlspecialchars($_SESSION['user_email']) ?> !</h1>
    <p>Vous êtes bien connecté.</p>
    <a href="logout.php">Se déconnecter</a>
</body>
</html>