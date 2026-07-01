<?php
require_once '../includes/config.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Supprimer un produit
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    
    // Récupérer le produit pour supprimer l'image
    $sql = "SELECT * FROM produits WHERE id = $id";
    $resultat = $pdo->query($sql);
    $produit = $resultat->fetch();
    
    if ($produit && !empty($produit['image'])) {
        $image_path = '../images/' . $produit['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $sql = "DELETE FROM produits WHERE id = $id";
    $pdo->query($sql);
    header('Location: dashboard.php');
    exit;
}

// Récupérer tous les produits
$sql = "SELECT * FROM produits ORDER BY date_ajout DESC";
$resultat = $pdo->query($sql);
$produits = $resultat->fetchAll();
?>

<?php include '../includes/headerAdmin.php'; ?>

<section class="partie-bijoux">
    <h2 class="titre-chic">Gestion des articles</h2>
    
    <div class="btn-ajout">
        <a href="ajout.php" class="gros-bouton">+ Ajouter un article</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $produit): ?>
            <tr>
                <td><?php echo $produit['id']; ?></td>
                <td>
                    <?php if (!empty($produit['image'])): ?>
                        <img src="../images/<?php echo $produit['image']; ?>" width="50" height="50">
                    <?php else: ?>
                        <span style="color:gray;">Pas d'image</span>
                    <?php endif; ?>
                </td>
                <td><?php echo $produit['nom']; ?></td>
                <td><?php echo number_format($produit['prix'], 2); ?> $</td>
                <td>
                    <a href="modifier.php?id=<?php echo $produit['id']; ?>" class="btn-modifier">Modifier</a>
                    <a href="dashboard.php?supprimer=<?php echo $produit['id']; ?>" class="btn-supprimer" onclick="return confirm('Voulez-vous vraiment supprimer cet article ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include '../includes/footer.php'; ?>