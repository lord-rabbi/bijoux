<?php
require_once 'includes/config.php';

// Récupérer les 3 derniers produits
$sql = "SELECT * FROM produits ORDER BY date_ajout DESC LIMIT 3";
$resultat = $pdo->query($sql);
$produits = $resultat->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<section class="zone-image">
    <img src="images/bracelet.jpg" alt="bijoux brillants">
    <div class="texte-par-dessus">
        <h2 class="titre-chic">Brille comme une étoile</h2>
        <p>Des bijoux faits pour te faire rayonner.</p>
        <a href="bijoux.php" class="gros-bouton">Voir les trésors</a>
    </div>
</section>

<main class="partie-bijoux">
    <h2 class="titre-chic">Nos dernières pépites</h2>
    <div class="rangée-bijoux">
        <?php if (empty($produits)): ?>
            <p>Aucun produit pour le moment.</p>
        <?php else: ?>
            <?php foreach ($produits as $produit): ?>
                <div class="cadre-brille">
                    <?php 
                    $image = 'images/' . $produit['image'];
                    if (!file_exists($image) || empty($produit['image'])) {
                        $image = 'images/default.jpg';
                    }
                    ?>
                    <img src="<?php echo $image; ?>" alt="<?php echo $produit['nom']; ?>">
                    <p><?php echo $produit['nom']; ?></p>
                    <p class="prix"><?php echo number_format($produit['prix'], 2); ?> $</p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<section id="apropos" class="coin-apropos">
    <h2 class="titre-chic">À propos de Bijoux Luxe</h2>
    <p>
        Bijoux Luxe propose des créations artisanales alliant élégance et originalité.  
        Chaque bijou est pensé pour sublimer votre style au quotidien.
    </p>
    <p>
        Nous sélectionnons avec soin des matériaux de qualité pour vous offrir des pièces durables et uniques.  
        Notre mission est de vous accompagner dans chaque moment spécial avec des bijoux qui ont du sens.
    </p>
</section>

<?php include 'includes/footer.php'; ?>