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

/* ---------------------------------------------------------
   1️⃣ Récupérer le prix du produit
--------------------------------------------------------- */
$sql = "SELECT pricePA FROM products WHERE idPA = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    die("Produit introuvable.");
}

$price = $product['pricePA'];
$quantity = 1; // quantité par défaut
$total_price = $price * $quantity;

/* ---------------------------------------------------------
   2️⃣ Ajouter au panier avec quantité + total_price
--------------------------------------------------------- */
$sql = "INSERT INTO cart (customer_id, product_id, quantity, total_price)
        VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt->execute([$customer_id, $product_id, $quantity, $total_price])) {
    echo "Produit ajouté au panier avec succès.";
} else {
    echo "Erreur lors de l'ajout au panier.";
}
?>