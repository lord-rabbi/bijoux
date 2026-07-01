<?php
// includes/fonction.php
require_once 'config.php';

// Récupérer tous les produits
function getProduits($limit = null, $offset = null) {
    global $pdo;
    $sql = "SELECT * FROM produits ORDER BY date_ajout DESC";
    if ($limit !== null) {
        $sql .= " LIMIT " . intval($limit);
        if ($offset !== null) {
            $sql .= " OFFSET " . intval($offset);
        }
    }
    $resultat = $pdo->query($sql);
    return $resultat->fetchAll();
}

// Récupérer un produit par son ID
function getProduitById($id) {
    global $pdo;
    $sql = "SELECT * FROM produits WHERE id = $id";
    $resultat = $pdo->query($sql);
    return $resultat->fetch();
}

// Compter le nombre total de produits
function countProduits() {
    global $pdo;
    $resultat = $pdo->query("SELECT COUNT(*) FROM produits");
    return $resultat->fetchColumn();
}
?>