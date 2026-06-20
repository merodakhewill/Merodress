<?php
session_start();
require 'connect.php'; // connexion BD

// Vérifier si le client est connecté
if (!isset($_SESSION['id'])) {
    die("Vous devez être connecté pour ajouter un produit au panier.");
}

$customer_id = $_SESSION['id'];

if (!isset($_POST['product_id'])) {
    die("Aucun produit sélectionné.");
}

$product_id = intval($_POST['product_id']);
if (!isset($_POST['size'])) {
    die("Aucune taille sélectionnée.");
}

$size = $_POST['size'];

// 1️⃣ Récupérer le prix du produit
$sql = "SELECT pricePA FROM products WHERE idPA = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result(); // récupérer un objet résultat
$product = $result->fetch_assoc();

if (!$product) {
    die("Produit introuvable.");
}

$price = $product['pricePA'];
$quantity = 1;
$total_price = $price * $quantity;

// 2️⃣ Vérifier si le produit existe déjà dans le panier
$sql_check = "SELECT idC, quantity FROM cart 
              WHERE customer_id = ? AND product_id = ? AND size = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("iis", $customer_id, $product_id, $size);
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("ii", $customer_id, $product_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$item = $result_check->fetch_assoc();

if ($item) {
    // Produit déjà présent → augmenter la quantité
    $new_quantity = $item['quantity'] + 1;
    $new_total = $new_quantity * $price;

    $sql_update = "UPDATE cart SET quantity = ?, total_price = ? WHERE idC = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("idi", $new_quantity, $new_total, $item['idC']);
    $stmt_update->execute();

} else {
    // Nouveau produit
   $sql_insert = "INSERT INTO cart (customer_id, product_id, quantity, size, total_price) 
               VALUES (?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("iiisd", $customer_id, $product_id, $quantity, $size, $total_price);
    $stmt_insert->execute();
}

header("Location: cart.php");
exit;
?>