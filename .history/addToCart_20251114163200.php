<?php
session_start();
require 'connect.php'; // connexion BD

// Vérifier si le client est connecté
if (!isset($_SESSION['id'])) {
    die("Vous devez être connecté pour ajouter un produit au panier.");
}

$customer_id = $_SESSION['id'];

// Vérifier que l’id du produit est bien envoyé
if (!isset($_POST['product_id'])) {
    die("Aucun produit sélectionné.");
}

$product_id = intval($_POST['product_id']);

// Vérifier si le produit est déjà dans le panier
$sql = "SELECT idC, quantity FROM cart WHERE customer_id = ? AND product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$customer_id, $product_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item) {
    // Produit déjà dans le panier → on augmente la quantité
    $new_qty = $item['quantity'] + 1;

    $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    if ($update->execute([$new_qty, $item['id']])) {
        echo "Quantité mise à jour.";
    } else {
        echo "Erreur lors de la mise à jour.";
    }

} else {
    // Produit pas encore dans le panier → on l’ajoute
    $insert = $conn->prepare("INSERT INTO cart (customer_id, product_id, quantity) VALUES (?, ?, 1)");
    if ($insert->execute([$customer_id, $product_id])) {
        echo "Produit ajouté au panier.";
    } else {
        echo "Erreur lors de l'ajout au panier.";
    }
}
?>