accuiel : 
----------------------------------------------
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
---------------------------------------------------------
login.php :
<?php
session_start();

// Si l'utilisateur est déjà connecté, on le redirige vers l'accueil
if (isset($_SESSION['user_id'])) {
    header('Location: accueil.php');
    exit;
}

// Récupération d'un éventuel message d'erreur
$erreur = $_SESSION['erreur'] ?? null;
unset($_SESSION['erreur']); // On efface l'erreur après l'avoir lue
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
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
            <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <label for="email">Email :</label>
        <input type="email" id="email" name="email" required placeholder="test@exemple.com">

        <label for="password">Mot de passe :</label>
        <input type="password" id="password" name="password" required placeholder="password123">

        <button type="submit">Connexion</button>
    </form>

</body>
</html>

------------------------------------------------------------------------

traitement.php : <?php
session_start();

// Vérifier que le formulaire a bien été soumis en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 1. Paramètres de connexion à la base de données (à adapter)
$host = 'localhost';
$dbname = 'ma_base';
$username = 'root';
$password_db = ''; // Vide par défaut sur XAMPP/WAMP, 'root' sur MAMP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password_db, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

// 2. Récupération et nettoyage des données
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['erreur'] = "Veuillez remplir tous les champs.";
    header('Location: login.php');
    exit;
}

// 3. Recherche de l'utilisateur en base
$stmt = $pdo->prepare("SELECT id, email, mot_de_passe FROM utilisateurs WHERE email = :email");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

// 4. Vérification du mot de passe haché
if ($user && password_verify($password, $user['mot_de_passe'])) {
    // Sécurisation de la session contre la fixation de session
    session_regenerate_id(true);
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];

    // Redirection vers la page protégée
    header('Location: accueil.php');
    exit;
} else {
    // Message générique pour ne pas indiquer si c'est l'email ou le mot de passe qui est faux
    $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
    header('Location: login.php');
    exit;
}
--------------------------------------------
base.php: CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

-- Exemple d'insertion d'un utilisateur test (Email: test@exemple.com / Mot de passe: password123)
INSERT INTO utilisateurs (email, mot_de_passe) 
VALUES ('test@exemple.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');