<?php
require_once 'includes/config.php';

// Pagination
$parpage = 8;
$total = $pdo->query("SELECT COUNT(*) FROM produits")->fetchColumn();
$pages = ceil($total / $parpage);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $pages && $pages > 0) $page = $pages;

$debut = ($page - 1) * $parpage;

// Récupérer les produits
$sql = "SELECT * FROM produits ORDER BY date_ajout DESC LIMIT $debut, $parpage";
$resultat = $pdo->query($sql);
$produits = $resultat->fetchAll();

// Message si ajout au panier
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<?php include 'includes/header.php'; ?>

<section class="partie-bijoux">
    <h2 class="titre-chic">Notre collection exclusive</h2>

    <?php if ($message): ?>
        <p style="color:green; font-weight:bold;"><?php echo $message; ?></p>
    <?php endif; ?>

    <div class="rangée-bijoux">
        <?php if (empty($produits)): ?>
            <p>Aucun produit disponible.</p>
        <?php else: ?>
            <?php foreach ($produits as $produit): ?>
                <div class="carte-produit">
                    <?php 
                    $image = 'images/' . $produit['image'];
                    if (!file_exists($image) || empty($produit['image'])) {
                        $image = 'images/default.jpg';
                    }
                    ?>
                    <img src="<?php echo $image; ?>" alt="<?php echo $produit['nom']; ?>">
                    <h3><?php echo $produit['nom']; ?></h3>
                    <p><?php echo $produit['description']; ?></p>
                    <span class="prix"><?php echo number_format($produit['prix'], 2); ?> $</span>
                    <a href="ajout.php?id=<?php echo $produit['id']; ?>" class="btn-ajouter-panier">Ajouter au panier</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="bijoux.php?page=<?php echo $page - 1; ?>" class="gros-bouton">Précédent</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a href="bijoux.php?page=<?php echo $i; ?>" class="gros-bouton" style="<?php echo ($i == $page) ? 'background-color:#a68b5b;' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $pages): ?>
                <a href="bijoux.php?page=<?php echo $page + 1; ?>" class="gros-bouton">Suivant</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>