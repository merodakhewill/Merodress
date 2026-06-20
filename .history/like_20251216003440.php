<?php
session_start();
require 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['id'])) {
    echo json_encode(["status"=>"not_logged"]);
    exit;
}

$user_id = $_SESSION['id'];
$product_id = intval($_POST['product_id']);

$conn->query("INSERT IGNORE INTO likes (user_id, product_id) VALUES ($user_id, $product_id)");

$res = $conn->query("SELECT COUNT(*) AS total FROM likes WHERE product_id=$product_id");
$row = $res->fetch_assoc();

echo json_encode([
  "status"=>"liked",
  "total"=>$row['total']
]);
$conn->close();
?>