<?php
require_once 'includes/config.php';

// Vérifier si le client est connecté
if (!isset($_SESSION['client'])) {
    header('Location: connexion.php');
    exit;
}

$client_id = $_SESSION['client'];
$panier = [];
$total = 0;

// Récupérer le panier
$sql = "SELECT p.*, pa.quantite FROM panier pa 
        JOIN produits p ON pa.produit_id = p.id 
        WHERE pa.client_id = $client_id";
$resultat = $pdo->query($sql);
$panier = $resultat->fetchAll();

foreach ($panier as $produit) {
    $total = $total + ($produit['prix'] * $produit['quantite']);
}
?>

<?php include 'includes/header.php'; ?>

<section class="partie-bijoux">
    <h2 class="titre-chic">Mon Panier</h2>

    <?php if (empty($panier)): ?>
        <p>Votre panier est vide.</p>
        <a href="bijoux.php" class="gros-bouton">Voir les bijoux</a>
    <?php else: ?>
        <?php foreach ($panier as $produit): ?>
            <div class="panier-ligne">
                <img src="images/<?php echo $produit['image']; ?>" alt="<?php echo $produit['nom']; ?>" width="80">
                <h3><?php echo $produit['nom']; ?></h3>
                <p>Prix : <?php echo number_format($produit['prix'], 2); ?> $</p>
                <p>Quantité : <?php echo $produit['quantite']; ?></p>
                <p>Sous-total : <?php echo number_format($produit['prix'] * $produit['quantite'], 2); ?> $</p>
                <a href="action.php?supprimer=<?php echo $produit['id']; ?>" class="btn-supprimer">Supprimer</a>
            </div>
        <?php endforeach; ?>
        
        <div class="panier-total">
            <h3>Total : <?php echo number_format($total, 2); ?> $</h3>
            <a href="action.php?vider=1" class="gros-bouton">Vider le panier</a>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>