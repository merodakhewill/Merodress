<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['id'])) {
    die("Vous devez être connecté.");
}

$customer_id = $_SESSION['id'];

// Récupérer le panier avec infos produits
$sql = "SELECT cart.product_id, cart.quantity, cart.total_price, cart.size,
               products.namePA, products.pricePA, products.stockPA, products.imagePA
        FROM cart
        JOIN products ON cart.product_id = products.idPA
        WHERE cart.customer_id = $customer_id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Votre panier est vide.");
}

// Transaction
$conn->begin_transaction();

try {

    $total_order = 0;

    // 1️⃣ Vérifier stock + calcul total
    while ($row = $result->fetch_assoc()) {

        if ($row['stockPA'] < $row['quantity']) {
            throw new Exception("Stock insuffisant pour le produit : " . $row['namePA']);
        }

        $total_order += $row['total_price'];
    }

    // Revenir au début du résultat
    $result->data_seek(0);

    // 2️⃣ Créer la commande
    $insert_order = $conn->prepare(
        "INSERT INTO orders (customer_id, total_price) VALUES (?, ?)"
    );
    $insert_order->bind_param("id", $customer_id, $total_order);
    $insert_order->execute();

    $order_id = $conn->insert_id;

    // 3️⃣ Traiter chaque produit
    while ($row = $result->fetch_assoc()) {

        // Mise à jour du stock
        $new_stock = $row['stockPA'] - $row['quantity'];
        $update_stock = $conn->prepare(
            "UPDATE products SET stockPA = ? WHERE idPA = ?"
        );
        $update_stock->bind_param("ii", $new_stock, $row['product_id']);
        $update_stock->execute();

        // Enregistrer les produits de la commande
        $insert_item = $conn->prepare(
            "INSERT INTO order_items 
            (order_id, product_id, product_name, price, quantity, size, image)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $insert_item->bind_param(
            "iisdisi",
            $order_id,
            $row['product_id'],
            $row['namePA'],
            $row['pricePA'],
            $row['quantity'],
            $row['size'],
            $row['imagePA']
        );
        $insert_item->execute();
    }

    // 4️⃣ Vider le panier
    $delete_cart = $conn->prepare("DELETE FROM cart WHERE customer_id = ?");
    $delete_cart->bind_param("i", $customer_id);
    $delete_cart->execute();

    // 5️⃣ Valider la transaction
    $conn->commit();

    // Redirection vers l'historique
    header("Location: orderHistory.php");
    exit;

} catch (Exception $e) {

    // Annuler en cas d’erreur
    $conn->rollback();
    echo "<h3>Erreur :</h3> " . $e->getMessage();
}

$conn->close();
?>
