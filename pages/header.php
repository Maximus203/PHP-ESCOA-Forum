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
                            <a class="nav-link" href="../index.php">Accueil</a>
                        </li>

                        <?php if (isset($_SESSION['email'])): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="./sujets.php">Sujets</a>
                            </li>        
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="d-flex">
                    <?php if (isset($_SESSION['email'])): ?>
                        <a href="./deconnexion.php" class="btn btn-danger">Se déconnecter</a>
                    <?php else: ?>
                        <a href="./inscription.php" class="btn btn-white">Inscription</a>
                        <a href="./connexion.php" class="btn btn-primary">Connexion</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>