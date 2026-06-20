<?php
include 'connect.php';

$cart_id = $_POST['cart_id'];
$quantity = $_POST['quantity'];

$sql = "UPDATE cart SET quantity = $quantity WHERE idC = $cart_id";
$conn->query($sql);

header("Location: cart.php");
exit;
?>