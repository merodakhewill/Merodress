<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include('connect.php');

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $result = $conn->query("SELECT*FROM customers WHERE email='$email'");

    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['name'];
            $_SESSION['idC'] = $user['idC'];
            $_SESSION['email'] = $user['email'];
            header("Location:merodress.php");
            exit;
        }else{
            echo '<script>alert("Wrong password");</script>';
        }
    }else{
        echo '<script>alert("No email found");</script>';
    }
}
?>
<form method="POST">
<h2>Login</h2>
Email:<input type="email" name="email" required><br>
Password:<input type="password" name="password" required><br>
<button type="submit" name="login">Login</button>