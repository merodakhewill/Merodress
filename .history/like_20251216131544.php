<?php
session_start();
require 'connect.php';

if (!isset($_SESSION['user_id'])) {
    echo "not_logged";
    exit;
}

if (!isset($_POST['product_id'])) {
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);

// Vérifier si déjà liké
$check = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND product_id = ?");
$check->bind_param("ii", $user_id, $product_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Unlike
    $del = $conn->prepare("DELETE FROM likes WHERE user_id = ? AND product_id = ?");
    $del->bind_param("ii", $user_id, $product_id);
    $del->execute();
    echo "unliked";
} else {
    // Like
    $add = $conn->prepare("INSERT INTO likes (user_id, product_id) VALUES (?, ?)");
    $add->bind_param("ii", $user_id, $product_id);
    $add->execute();
    echo "liked";
}
