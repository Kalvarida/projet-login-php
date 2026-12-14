<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['erreur'] = 'Veuillez remplir tous les champs.';
    $_SESSION['ancien_email'] = $email;
    header('Location: login.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['erreur'] = 'Veuillez saisir une adresse email valide.';
    $_SESSION['ancien_email'] = $email;
    header('Location: login.php');
    exit;
}

$host = 'localhost';
$dbname = 'ma_base';
$dbUsername = 'root';
$dbPassword = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbUsername, $dbPassword, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $stmt = $pdo->prepare('SELECT id, email, mot_de_passe FROM utilisateurs WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $_SESSION['erreur'] = 'Impossible de se connecter à la base de données.';
    $_SESSION['ancien_email'] = $email;
    header('Location: login.php');
    exit;
}

if ($user && password_verify($password, $user['mot_de_passe'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];

    header('Location: accueil.php');
    exit;
}

$_SESSION['erreur'] = 'Email ou mot de passe incorrect.';
$_SESSION['ancien_email'] = $email;
header('Location: login.php');
exit;
