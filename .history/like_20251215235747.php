<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['id'])) {
    echo json_encode(["status" => "not_logged"]);
    exit;
}

$user_id = $_SESSION['id'];
$product_id = intval($_POST['product_id']);

// Vérifier si déjà liké
$check = $conn->query("SELECT id FROM likes WHERE user_id=$user_id AND product_id=$product_id");

if ($check->num_rows == 0) {
    $conn->query("INSERT INTO likes (user_id, product_id) VALUES ($user_id, $product_id)");
}

// Compter les likes
$res = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE product_id=$product_id");
$row = $res->fetch_assoc();

echo json_encode([
    "status" => "liked",
    "total" => $row['total']
]);
