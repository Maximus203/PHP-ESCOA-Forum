<?php
session_start();
require_once "../db/db.php";

if (!isset($_SESSION['email'])) {
    header("Location: ./connexion.php");
    exit();
}

if (isset($_GET['sujet'])) {
    deleteSujet($_GET['sujet']);
    header("Location: ./sujets.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['titre']) || empty($_POST['contenu'])) {
        echo "<script>alert('Tous les champs sont requis.');</script>";
        exit();
    }

    createSujet($_POST['titre'], $_POST['contenu'], $_SESSION['id']);

}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ESCOA Forum - Sujet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
   
    <?php include 'header.php'; ?>


    <div class="container mt-5">
        <h1 class="text-center">Sujets</h1>
        <form class="w-50 mx-auto" method="POST" action="">

            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" class="form-control" id="titre" name="titre" required>
            </div>
            <div class="mb-3">
                <label for="contenu" class="form-label">Contenu</label>
                <textarea class="form-control" id="contenu" name="contenu" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Créer le sujet</button>
        </form>

        <div class="mt-5">
            <h2 class="text-center">Tous les sujets</h2>
            <?php
                $sujets = getAllSujets();
                if ($sujets):
                    foreach ($sujets as $sujet):
            ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <?php echo $sujet['titre']; ?> 
                            <?php if ($_SESSION["id"] == $sujet["auteur_id"]): ?>
                                <a href="sujets.php?sujet=<?php echo $sujet['id']; ?>" class="btn btn-danger btn-sm">Supprimer</a>
                            <?php endif; ?>
                        </div>
                        <p class="card-text px-5"><?php echo nl2br($sujet['contenu']); ?></p>
                        <p class="card-text px-5"><small class="text-muted">Posté par <?php echo $sujet['username']; ?> le <?php echo $sujet['date_creation']; ?></small></p>
                    </div>
                </div>
            <?php
                    endforeach;
                else:
            ?>
                <p class="text-center">Aucun sujet trouvé.</p>
            <?php endif; ?>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>