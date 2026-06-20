<?php
session_start();
require 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['idPA'] ?? null; // si modification
    $name = $_POST['namePA'];
    $price = floatval($_POST['pricePA']);
    $stock = intval($_POST['stockPA']);
    $size = $_POST['sizePA'];
    $category = $_POST['categoryPA'];
    $description = $_POST['descriptionPA'];

    // Gestion de l'image uploadée
    $imagePath = null;
    if (isset($_FILES['imagePA']) && $_FILES['imagePA']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $imagePath = $targetDir . time() . '_' . basename($_FILES['imagePA']['name']);
        move_uploaded_file($_FILES['imagePA']['tmp_name'], $imagePath);

        // Si modification, supprimer l'ancienne image
        if ($id) {
            $oldImgRes = $conn->query("SELECT imagePA FROM products WHERE idPA = $id");
            if ($oldImgRes->num_rows > 0) {
                $oldImg = $oldImgRes->fetch_assoc()['imagePA'];
                if (file_exists($oldImg)) unlink($oldImg);
            }
        }
    }

    if (isset($_POST['add'])) {
        // Ajouter un nouveau produit
        $stmt = $conn->prepare("INSERT INTO products (namePA, pricePA, stockPA, sizePA, categoryPA, descriptionPA, imagePA) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sdissss", $name, $price, $stock, $size, $category, $description, $imagePath);
        $stmt->execute();
        $_SESSION['message'] = "Product added successfully!";
    } elseif (isset($_POST['update'])) {
        // Mettre à jour un produit existant
        if ($imagePath) {
            $stmt = $conn->prepare("UPDATE products SET namePA=?, pricePA=?, stockPA=?, sizePA=?, categoryPA=?, descriptionPA=?, imagePA=? WHERE idPA=?");
            $stmt->bind_param("sdissssi", $name, $price, $stock, $size, $category, $description, $imagePath, $id);
        } else {
            $stmt = $conn->prepare("UPDATE products SET namePA=?, pricePA=?, stockPA=?, sizePA=?, categoryPA=?, descriptionPA=? WHERE idPA=?");
            $stmt->bind_param("sdisssi", $name, $price, $stock, $size, $category, $description, $id);
        }
        $stmt->execute();
        $_SESSION['message'] = "Product updated successfully!";
    }

    $stmt->close();
    $conn->close();
    header("Location: adminpage.php");
    exit;
}
?>