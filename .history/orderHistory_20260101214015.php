<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['id'])) {
    exit("Aucun utilisateur connecté");
}

$customer_id = $_SESSION['id'];

$sqlOrders = "SELECT * FROM orders
              WHERE customer_id = $customer_id
              ORDER BY order_date DESC";

$orders = $conn->query($sqlOrders);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Historique des commandes</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 20px;
        }
        .order {
            background: white;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }
        img {
            width: 60px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2>Votre historique de commandes</h2>

<?php while ($order = $orders->fetch_assoc()): ?>

<div class="order">
    <h3>Commande #<?= $order['idO']; ?></h3>
    <p><strong>Date :</strong> <?= $order['order_date']; ?></p>
    <p><strong>Total :</strong> <?= $order['total_price']; ?> $</p>
    <p><strong>Statut :</strong> <?= $order['status']; ?></p>

    <hr>

    <?php
    $items = $conn->query("SELECT * FROM order_items WHERE order_id = {$order['idO']}");
    while ($item = $items->fetch_assoc()):
    ?>
        <p>
            <img src="/C/MAMP/htdocs/Merodress/<?= $item['image']; ?>">
            <strong><?= $item['product_name']; ?></strong><br>
            Taille : <?= $item['size']; ?> |
            Quantité : <?= $item['quantity']; ?> |
            Prix : <?= $item['price']; ?> $
        </p>
    <?php endwhile; ?>
</div>

<?php endwhile; ?>

</body>
</html>
