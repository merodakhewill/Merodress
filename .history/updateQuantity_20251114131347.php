<?php
include 'connect.php';

// Vérifier que les champs existent
if (!isset($_POST['cart_id']) || !isset($_POST['quantity'])) {
    die("Erreur : données manquantes.");
}

$cart_id = intval($_POST['cart_id']);
$quantity = intval($_POST['quantity']);

// Facultatif : limiter la quantité pour qu’elle ne dépasse pas le stock
$result = $conn->query("SELECT products.stockPA 
                        FROM cart 
                        JOIN products ON cart.product_id = products.idPa
                        WHERE cart.idC = $cart_id");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($quantity > $row['stockPA']) {
        $quantity = $row['stockPA'];
    }
} else {
    die("Produit introuvable.");
}

// Mettre à jour la quantité
$stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE idC = ?");
$stmt->bind_param("ii", $quantity, $cart_id);
$stmt->execute();

header("Location: cart.php");
exit;
?>