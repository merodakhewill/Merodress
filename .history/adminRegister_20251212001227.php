<?php
session_start();
require 'connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO admins (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        $message = "Admin successfully created!";
    } else {
        $message = "Error: Username already exists.";
    }
}
?>
<head>
<title>Admin Register</title>
<style>
/* TITRE */
h2 {
    text-align: center;
    font-family: Arial, sans-serif;
    font-size: 28px;
    font-weight: bold;
    text-transform: uppercase;
    color: rgb(250, 247, 179);
    margin-bottom: 20px;
    animation: colorChange 4s infinite linear;
}

/* Animation de couleur */
@keyframes colorChange {
    0%   { color: white; }
    33%  { color: rgb(250, 247, 179); }
    66%  { color: rgba(218, 241, 139, 1); }
    100% { color: white; }
}

/* Formulaire */
form {
    background: rgba(255,255,255,0.9);
    padding: 25px;
    border-radius: 12px;
    width: 350px;
    margin: 0 auto 20px auto;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
    font-family: Arial, sans-serif;
}

/* Champs input */
form input {
    width: 95%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-top: 5px;
    margin-bottom: 15px;
    font-size: 15px;
}

/* Bouton */
button {
    width: 100%;
    background: linear-gradient(to right, rgb(6,79,225), rgb(78,179,233));
    color: white;
    border: none;
    padding: 12px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: 0.2s;
}

button:hover {
    transform: scale(1.05);
}

/* Message */
p {
    text-align: center;
    font-weight: bold;
}
body {
    background: linear-gradient(to right, rgba(6, 79, 225, 0.3), rgba(78, 179, 233, 0.4));
    margin: 0;
    padding: 20px;
}
</style>

</head>
<h2>Register Admin</h2>
<p style="color:green;"><?= $message ?></p>

<form method="POST">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>
</form>