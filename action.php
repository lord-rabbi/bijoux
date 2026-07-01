<?php
require_once 'includes/config.php';

// Vérifier si le client est connecté
if (!isset($_SESSION['client'])) {
    header('Location: connexion.php');
    exit;
}

$client_id = $_SESSION['client'];

// Supprimer un produit
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    $sql = "DELETE FROM panier WHERE client_id = $client_id AND produit_id = $id";
    $pdo->query($sql);
}

// Vider tout le panier
if (isset($_GET['vider'])) {
    $sql = "DELETE FROM panier WHERE client_id = $client_id";
    $pdo->query($sql);
}

header('Location: panier.php');
exit;
?>