<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "ecom";

$conn = new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
    die("Connexion failed :".$conn->connect_error);
}else{
    echo "Connected";
}
$conn->close();
?>