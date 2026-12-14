CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

-- Exemple d'insertion d'un utilisateur test (Email: test@exemple.com / Mot de passe: password123)
INSERT INTO utilisateurs (email, mot_de_passe) 
VALUES ('test@exemple.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');