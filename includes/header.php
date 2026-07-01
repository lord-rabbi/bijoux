<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bijoux Luxe</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <header class="haut-de-page">
        <h1 class="titre-chic">Bienvenue chez Bijoux Luxe</h1>
        <nav class="menu-simple">
            <a href="index.php">Accueil</a>
            <a href="index.php#apropos">A propos</a>
            <a href="bijoux.php">Nos Bijoux</a>
            <a href="panier.php">Panier</a>
                        
            <?php if (isset($_SESSION['client'])): ?>
                <a href="logout.php">Déconnexion</a>
            <?php else: ?>
                <a href="connexion.php">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>