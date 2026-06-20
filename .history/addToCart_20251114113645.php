<?php
 <?php
session_start();
require 'connect.php'; // connexion BD

// Vérifier si le client est connecté
if (!isset($_SESSION['customer_id'])) {
    die("Vous devez être connecté pour ajouter un produit au panier.");
}

$customer_id = $_SESSION['customer_id'];

// Vérifier que l’id du produit est bien envoyé
if (!isset($_POST['product_id'])) {
    die("Aucun produit sélectionné.");
}

$product_id = intval($_POST['product_id']);

// Préparer la requête
$sql = "INSERT INTO cart (customer_id, product_id) VALUES (?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt->execute([$customer_id, $product_id])) {
    echo "Produit ajouté au panier avec succès.";
    // Tu peux rediriger :
    // header("Location: cart.php");
} else {
    echo "Erreur lors de l'ajout au panier.";
}
?>
?>