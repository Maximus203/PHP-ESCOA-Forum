<?php


try {
    # Connexion au serveur de base de données
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    # Création de la base de données si elle n'existe pas: escoa_forum
    $pdo->exec("CREATE DATABASE IF NOT EXISTS escoa_forum");
    $pdo->exec("USE escoa_forum");


    # Création de la table utilisateur si elle n'existe pas (id, username, filiere, email, password)
    $pdo->exec("CREATE TABLE IF NOT EXISTS utilisateur (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        filiere VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    # Création de la table sujet si elle n'existe pas (id, titre, contenu, auteur_id, date_creation)
    $pdo->exec("CREATE TABLE IF NOT EXISTS sujet (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(255) NOT NULL,
        contenu TEXT NOT NULL,
        auteur_id INT(11) NOT NULL,
        date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (auteur_id) REFERENCES utilisateur(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    # Rendre global $pdo pour l'utiliser dans d'autres fichiers
    global $pdo;
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}


// Fonction pour la connexion utilisateur
function login($email, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Connexion réussie
        $_SESSION['email'] = $user['email'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['id'] = $user['id'];
        header("Location: ../index.php");
        exit();
    } else {
        echo "<script>alert('Identifiants invalides.');</script>";
    }
}

// Fonction pour enregistrer un nouveau sujet
function createSujet($titre, $contenu, $auteur_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO sujet (titre, contenu, auteur_id) VALUES (?, ?, ?)");
    return $stmt->execute([$titre, $contenu, $auteur_id]);
}

// Fonction pour récupérer tous les sujets
function getAllSujets() {
    global $pdo;
    $stmt = $pdo->query("SELECT s.*, u.username FROM sujet s JOIN utilisateur u ON s.auteur_id = u.id ORDER BY s.date_creation DESC");
    return $stmt->fetchAll();
}

// Fonction pour supprimer un sujet par son ID
function deleteSujet($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM sujet WHERE id = ?");
    return $stmt->execute([$id]);
}