<?php
session_start();
include 'connect.php';

/* 1️⃣ Empêcher l'inscription si l'utilisateur est déjà connecté */
if (isset($_SESSION['id'])) {
    echo "You are already logged in. Registration is not allowed.";
    exit();
}

/* 2️⃣ Vérifier la méthode POST */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    /* 3️⃣ Vérifier que tous les champs sont remplis */
    if (
        empty($_POST['name']) ||
        empty($_POST['email']) ||
        empty($_POST['password'])
    ) {
        echo "All fields are required.";
        exit();
    }

    /* 4️⃣ Sécurisation des données */
    $name = $conn->real_escape_string(trim($_POST['name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    /* 5️⃣ Vérifier si l'email existe déjà */
    $checkEmail = "SELECT id FROM customers WHERE email = '$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "This email is already registered.";
        exit();
    }

    /* 6️⃣ Insertion */
    $sql = "INSERT INTO customers (name, email, password)
            VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
