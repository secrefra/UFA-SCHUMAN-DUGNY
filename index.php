<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gestion de Produits</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">MaBoutique</a>
                <ul class="nav-links">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li><a href="crud/index.php">Produits</a></li>
                        <li><a href="auth/logout.php" class="btn btn-danger">Déconnexion</a></li>
                    <?php else: ?>
                        <li><a href="auth/login.php">Connexion</a></li>
                        <li><a href="auth/register.php" class="btn">Inscription</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <h1>Bienvenue sur MaBoutique</h1>
            <p>Une application de gestion de produits simple et efficace.</p>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="crud/index.php" class="btn">Gérer mes produits</a>
            <?php else: ?>
                <div class="cta-group">
                    <a href="auth/register.php" class="btn">Commencer maintenant</a>
                    <a href="auth/login.php" class="btn btn-secondary">Se connecter</a>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="container" style="text-align: center; margin-top: 4rem; color: var(--secondary-color);">
            <p>&copy; <?php echo date('Y'); ?> MaBoutique. Projet PHP Pur.</p>
        </div>
    </footer>
</body>
</html>
