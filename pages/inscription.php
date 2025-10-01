<?php
session_start();
require_once "../db/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['username']) || empty($_POST['filiere']) || empty($_POST['email']) || empty($_POST['password'])) {
        echo "<script>alert('Tous les champs sont requis.');</script>";
        exit();
    }

    $username = $_POST['username'];
    $filiere = $_POST['filiere'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO utilisateur (username, filiere, email, password) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$username, $filiere, $email, $password])) {
        $_SESSION['email'] = $email;
        $_SESSION['username'] = $username;
        $_SESSION['id'] = $pdo->lastInsertId();
        header("Location: ../index.php");
        exit();
    } else {
        echo "<script>alert('Erreur lors de l'inscription. Veuillez réessayer.');</script>";
    }
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESCOA Forum - Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

    <?php include 'header.php'; ?>
    <div class="container mt-5">
        <h1 class="text-center">Inscription</h1>
        <form class="w-50 mx-auto" method="POST" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            
            <div class="mb-3">
                <label for="filiere" class="form-label">Filière</label>
                <input type="text" class="form-control" id="filiere" name="filiere" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-success">S'inscrire</button>
        </form>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>