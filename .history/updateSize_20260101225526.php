<?php
session_start();
include 'connect.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    die("You must be logged in.");
}

// Vérifier que les données POST existent
if (!isset($_POST['cart_id']) || !isset($_POST['size'])) {
    die("Invalid request.");
}

$cart_id = $_POST['cart_id'];
$size = $_POST['size'];

// Préparer et exécuter la mise à jour
$update = $conn->prepare("UPDATE cart SET size = ? WHERE idC = ?");
$update->bind_param("si", $size, $cart_id);

if ($update->execute()) {
    // Redirection vers le panier
    header("Location: yourCart.php"); // Remplace "yourCart.php" par le nom réel de ta page panier
    exit;
} else {
    echo "Erreur lors de la mise à jour de la taille.";
}

$conn->close();
?>
