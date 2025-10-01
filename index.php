<?php
session_start();

// TODO: Crée une page de profil pour l'utilisateur connecté
// Cette page doit afficher les informations de l'utilisateur
// et permettre de modifier ses informations.


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESCOA Forum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">ESCOA Forum</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="./index.php">Accueil</a>
                        </li>
                        


                    <?php if (isset($_SESSION['email'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="./pages/sujets.php">Sujets</a>
                        </li>        
                    <?php endif; ?>

                    </ul>
                </div>
                <div class="d-flex">
                    <?php if (isset($_SESSION['email'])): ?>
                        <a href="./pages/deconnexion.php" class="btn btn-danger">Se déconnecter</a>
                    <?php else: ?>
                        <a href="./pages/inscription.php" class="btn btn-white">Inscription</a>
                        <a href="./pages/connexion.php" class="btn btn-primary">Connexion</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>

    <?php if (isset($_SESSION['email'])): ?>
    <div class="container mt-5">
        <h1>Bienvenue <?php echo $_SESSION['username']; ?></h1>
        <p>Discutez de vos sujets préférés ici.</p>
    </div>
    <?php else: ?>
    <div class="container mt-5">
        <h1>Bienvenue sur le forum ESCOA</h1>
        <p>Veuillez vous connecter ou vous inscrire pour participer aux discussions.</p>
    </div>
    <?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>