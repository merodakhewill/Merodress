<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecom";

$conn = new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
    die("Connexion failed :".$conn->connect_error);
}
echo "roi";
?>