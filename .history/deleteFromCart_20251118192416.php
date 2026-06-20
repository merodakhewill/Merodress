<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['id'])) {
    die("You must be logged in.");
}

if (!isset($_POST['cart_id'])) {
    die("No product selected.");
}

$cart_id = intval($_POST['cart_id']);

$stmt = $conn->prepare("DELETE FROM cart WHERE idC = ?");
$stmt->bind_param("i", $cart_id);
$stmt->execute();

header("Location: cart.php");
exit;
?>