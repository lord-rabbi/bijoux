<?php
require_once '../includes/config.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$erreur = '';
$succes = '';

// Récupérer l'ID du produit
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$id = (int)$_GET['id'];

// Récupérer le produit
$sql = "SELECT * FROM produits WHERE id = $id";
$resultat = $pdo->query($sql);
$produit = $resultat->fetch();

if (!$produit) {
    header('Location: dashboard.php');
    exit;
}

if ($_POST) {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $image = $produit['image'];
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $dossier = '../images/articles/';
        
        if (!file_exists($dossier)) {
            mkdir($dossier, 0777, true);
        }
        
        $nom_fichier = time() . '_' . basename($_FILES['image']['name']);
        $chemin = $dossier . $nom_fichier;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $chemin)) {
            if (!empty($produit['image']) && file_exists('../images/' . $produit['image'])) {
                unlink('../images/' . $produit['image']);
            }
            $image = 'articles/' . $nom_fichier;
        } else {
            $erreur = 'Erreur lors de l\'upload de l\'image';
        }
    }
    
    if (empty($erreur)) {
        $sql = "UPDATE produits SET nom = '$nom', description = '$description', prix = '$prix', image = '$image' WHERE id = $id";
        $pdo->query($sql);
        $succes = 'Article modifié avec succès !';
        
        // Recharger les données
        $sql = "SELECT * FROM produits WHERE id = $id";
        $resultat = $pdo->query($sql);
        $produit = $resultat->fetch();
    }
}
?>

<?php include '../includes/headerAdmin.php'; ?>

<section class="partie-bijoux">
    <h2 class="titre-chic">Modifier : <?php echo $produit['nom']; ?></h2>

    <?php if ($succes): ?>
        <p style="color:green; font-weight:bold;"><?php echo $succes; ?></p>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <p style="color:red; font-weight:bold;"><?php echo $erreur; ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-article">
        <label>Nom</label>
        <input type="text" name="nom" value="<?php echo $produit['nom']; ?>" required>

        <label>Description</label>
        <textarea name="description" required><?php echo $produit['description']; ?></textarea>

        <label>Prix ($)</label>
        <input type="number" name="prix" step="0.01" value="<?php echo $produit['prix']; ?>" required>

        <label>Image actuelle</label>
        <?php if (!empty($produit['image'])): ?>
            <img src="../images/<?php echo $produit['image']; ?>" width="100" style="display:block; margin:10px 0;">
        <?php else: ?>
            <p>Pas d'image</p>
        <?php endif; ?>

        <label>Nouvelle image (laisser vide pour garder l'actuelle)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" class="gros-bouton">Modifier l'article</button>
    </form>
</section>

<?php include '../includes/footer.php'; ?>