<?php
require_once 'includes/config.php';

// Vérifier si le client est connecté
if (!isset($_SESSION['client'])) {
    header('Location: connexion.php');
    exit;
}

$client_id = $_SESSION['client'];

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // Vérifier si le produit existe
    $sql = "SELECT * FROM produits WHERE id = $id";
    $resultat = $pdo->query($sql);
    $produit = $resultat->fetch();
    
    if ($produit) {
        // Vérifier si déjà dans le panier
        $sql = "SELECT * FROM panier WHERE client_id = $client_id AND produit_id = $id";
        $resultat = $pdo->query($sql);
        $existe = $resultat->fetch();
        
        if ($existe) {
            // Augmenter la quantité
            $sql = "UPDATE panier SET quantite = quantite + 1 WHERE client_id = $client_id AND produit_id = $id";
            $pdo->query($sql);
        } else {
            // Ajouter au panier
            $sql = "INSERT INTO panier (client_id, produit_id, quantite) VALUES ($client_id, $id, 1)";
            $pdo->query($sql);
        }
        
        $_SESSION['message'] = 'Article ajouté au panier !';
        header('Location: bijoux.php');
        exit;
    }
}

header('Location: bijoux.php');
exit;
?>