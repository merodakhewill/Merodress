<?php
include 'connect.php';

// Vérifier que les champs existent
if (!isset($_POST['cart_id']) || !isset($_POST['quantity'])) {
    die("Erreur : données manquantes.");
}

$cart_id = intval($_POST['cart_id']);
$quantity = intval($_POST['quantity']);

// Récupérer le stock et le prix du produit
$result = $conn->query("SELECT cart.product_id, products.stockPA, products.pricePA 
                        FROM cart 
                        JOIN products ON cart.product_id = products.idPA
                        WHERE cart.idC = $cart_id");

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Limiter la quantité au stock
    if ($quantity > $row['stockPA']) {
        $quantity = $row['stockPA'];
    }

    // Calculer le total_price
    $total_price = $row['pricePA'] * $quantity;

    // Mettre à jour quantity et total_price
    $stmt = $conn->prepare("UPDATE cart SET quantity = ?, total_price = ? WHERE idC = ?");
    $stmt->bind_param("idi", $quantity, $total_price, $cart_id);
    $stmt->execute();

} else {
    die("Produit introuvable.");
}

header("Location: cart.php");
exit;
?>