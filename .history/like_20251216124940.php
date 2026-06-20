<?php
session_start();
include 'connect.php';

// Vérifier connexion
if (!isset($_SESSION['id'])) {
    echo "not_logged";
    exit;
}

$user_id = $_SESSION['id'];
$product_id = intval($_POST['product_id']);

// Vérifier si déjà liké
$check = $conn->query("
    SELECT * FROM likes 
    WHERE user_id = $user_id AND product_id = $product_id
");

if ($check->num_rows > 0) {
    // Déjà liké → unlike
    $conn->query("
        DELETE FROM likes 
        WHERE user_id = $user_id AND product_id = $product_id
    ");
    echo "unliked";
} else {
    // Pas encore liké → like
    $conn->query("
        INSERT INTO likes (user_id, product_id)
        VALUES ($user_id, $product_id)
    ");
    echo "liked";
}
$conn->close();
?>