<?php
require_once '../includes/config.php';

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

$erreur = '';
$succes = '';

if ($_POST) {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $dossier = '../images/articles/';
        
        if (!file_exists($dossier)) {
            mkdir($dossier, 0777, true);
        }
        
        $nom_fichier = time() . '_' . basename($_FILES['image']['name']);
        $chemin = $dossier . $nom_fichier;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $chemin)) {
            $image = 'articles/' . $nom_fichier;
        } else {
            $erreur = 'Erreur lors de l\'upload de l\'image';
        }
    }
    
    if (empty($erreur)) {
        $sql = "INSERT INTO produits (nom, description, prix, image) VALUES ('$nom', '$description', '$prix', '$image')";
        $pdo->query($sql);
        $succes = 'Article ajouté avec succès !';
    }
}
?>

<?php include '../includes/headerAdmin.php'; ?>

<section class="partie-bijoux">
    <h2 class="titre-chic">Nouvel article</h2>

    <?php if ($succes): ?>
        <p style="color:green; font-weight:bold;"><?php echo $succes; ?></p>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <p style="color:red; font-weight:bold;"><?php echo $erreur; ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="form-article">
        <label>Nom</label>
        <input type="text" name="nom" required>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Prix ($)</label>
        <input type="number" name="prix" step="0.01" required>

        <label>Image</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" class="gros-bouton">Ajouter l'article</button>
    </form>
</section>

<?php include '../includes/footer.php'; ?>