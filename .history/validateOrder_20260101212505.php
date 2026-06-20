<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['id'])) {
    die("You must be logged in.");
}

$customer_id = $_SESSION['id'];

// Récupérer tous les produits du panier
$sql = "SELECT cart.idC, cart.product_id, cart.quantity, 
               products.stockPA 
        FROM cart
        JOIN products ON cart.product_id = products.idPA
        WHERE cart.customer_id = $customer_id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Votre panier est vide.");
}

// Début de transaction pour éviter les erreurs
$conn->begin_transaction();

try {

    while ($row = $result->fetch_assoc()) {

        $product_id = $row['product_id'];
        $quantity = $row['quantity'];
        $stock = $row['stockPA'];

        // Vérifier que le stock est suffisant
        if ($stock < $quantity) {
            throw new Exception("Stock insuffisant pour le produit ID $product_id");
        }

        // Update du stock
        $new_stock = $stock - $quantity;

        $update_stock = $conn->prepare("UPDATE products SET stockPA = ? WHERE idPA = ?");
        $update_stock->bind_param("ii", $new_stock, $product_id);
        $update_stock->execute();
    }

    // Tout s'est bien passé → vider le panier
    $delete_cart = $conn->prepare("DELETE FROM cart WHERE customer_id = ?");
    $delete_cart->bind_param("i", $customer_id);
    $delete_cart->execute();

    // Valider la transaction
    $conn->commit();

    echo "<h2>Commande validée avec succès !</h2>";
    echo "<p>Votre stock a été mis à jour et le panier a été vidé.</p>";
    echo "<a href='merodress.php'>Retour à la boutique</a>";

} catch (Exception $e) {

    // Annule tout en cas de problème
    $conn->rollback();
    echo "Erreur : " . $e->getMessage();
}

$conn->close();
?>