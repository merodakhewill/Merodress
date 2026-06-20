<?php
session_start();
require 'connect.php';

// 🔹 Déconnexion
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_id']);
    session_destroy();
    header("Location: adminpage.php");
    exit;
}

// 🔹 Traitement du login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
    } else {
        $error = "Incorrect username or password.";
    }
}

// 🔹 Si pas connecté → afficher le formulaire login et arrêter ici
if (!isset($_SESSION['admin_id'])):
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
/* Conteneur du formulaire */
.logAd {
    width: 350px;
    margin: 50px auto;
    padding: 30px;
    background: linear-gradient(to right, rgba(6,79,225,0.5), rgba(78,179,233,0.5));
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    font-family: Arial, sans-serif;
    color: white;
}

/* Titres / labels */
.logAd label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    text-transform: uppercase;
}

/* Champs input */
.logAd input[type="text"],
.logAd input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
}

/* Bouton */
.logAd button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(to right, rgb(6,79,225), rgb(78,179,233));
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.logAd button:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
.logAd p {
    text-align: center;
    font-size: 14px;
    margin-top: 10px;
    color: #fff; /* blanc pour bien contraster avec le fond dégradé */
}

.logAd p a {
    color: rgb(250, 247, 179); /* couleur jaune douce */
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
}

.logAd p a:hover {
    color: rgba(218, 241, 139, 1); /* couleur plus claire au survol */
    text-decoration: underline;
}

.titAd {
    text-align: center;
    font-family: Arial, sans-serif;
    font-size: 28px;
    font-weight: bold;
    text-transform: uppercase;
    color: rgb(250, 247, 179); /* couleur principale */
    margin-bottom: 20px;
    animation: colorChange 4s infinite linear;
}

/* Animation de changement de couleur */
@keyframes colorChange {
    0%   { color: white; }
    33%  { color: rgb(250, 247, 179); }
    66%  { color: rgba(218, 241, 139, 1); }
    100% { color: white; }
}

body {
    background: linear-gradient(to right, rgba(6,79,225,0.3), rgba(78,179,233,0.4));
}
</style>

</head>
<body>

<h2 class="titAd">Admin Login</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<div class="logAd">
<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>
<p>No account? <a href="adminRegister.php">Create admin account</a></p>
</div>


</body>
</html>

<?php exit; endif; ?>

<?php
// 🔹 Gestion suppression
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    // Supprimer l'image du serveur
    $imgRes = $conn->query("SELECT imagePA FROM products WHERE idPA = $id");
    if ($imgRes->num_rows > 0) {
        $imgRow = $imgRes->fetch_assoc();
        if (file_exists($imgRow['imagePA'])) unlink($imgRow['imagePA']);
    }

    $conn->query("DELETE FROM products WHERE idPA = $id");
    header("Location: adminpage.php");
    exit;
}

// 🔹 Gestion édition
$product = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM products WHERE idPA = $id");
    if ($res->num_rows > 0) {
        $product = $res->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<style>

/* ------- GLOBAL PAGE ------- */
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, rgba(6, 79, 225, 0.3), rgba(78, 179, 233, 0.4));
    margin: 0;
    padding: 20px;
}

/* TITRES */
h1, h2 {
    text-transform: uppercase;
    text-align: center;
    font-weight: 700;
    animation: colorChange 4s infinite linear;
}

/* Ton changement de couleur */
@keyframes colorChange {
    0%   { color: white; }
    33%  { color: rgb(250, 247, 179); }
    66%  { color: rgba(218, 241, 139, 1); }
    100% { color: white; }
}

/* ------- LOGIN FORM ------- */
form {
    background: rgba(255,255,255,0.9);
    padding: 20px;
    border-radius: 12px;
    width: 350px;
    margin: 20px auto;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
}

form input, form textarea, form select {
    width: 95%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    margin-top: 5px;
    margin-bottom: 15px;
    font-size: 15px;
}

/* BOUTONS */
button {
    background: linear-gradient(to right, rgb(6,79,225), rgb(78,179,233));
    color: white;
    border: none;
    padding: 12px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: 0.2s;
}

button:hover {
    transform: scale(1.05);
}

/* ------- TABLE PRODUITS ------- */
table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

table th {
    background: rgb(6,79,225);
    color: white;
    padding: 12px;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

table tr:hover {
    background: rgba(218, 241, 139, 0.3);
}

/* Liens */
a {
    color: rgb(6,79,225);
    font-weight: bold;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

</style>

</head>
<body>

<h1>Admin Panel</h1>
<a href="adminpage.php?logout=1">Logout</a>
<a href="support_admin.php" style="margin-left:10px;">Clients</a>

<hr>
<h2><?= isset($product) ? "Edit Product" : "Add New Product" ?></h2>

<form method="POST" action="addProduct.php" enctype="multipart/form-data">
    <input type="hidden" name="idPA" value="<?= $product['idPA'] ?? '' ?>">

    <label>Product Name:</label><br>
    <input type="text" name="namePA" value="<?= $product['namePA'] ?? '' ?>" required><br><br>

    <label>Description:</label><br>
    <textarea name="descriptionPA" required><?= $product['descriptionPA'] ?? '' ?></textarea><br><br>

    <label>Price:</label><br>
    <input type="number" name="pricePA" step="0.01" value="<?= $product['pricePA'] ?? '' ?>" required><br><br>

    <label>Stock:</label><br>
    <input type="number" name="stockPA" value="<?= $product['stockPA'] ?? '' ?>" required><br><br>

    <label>Sizes (space-separated):</label><br>
    <input type="text" name="sizePA" value="<?= $product['sizePA'] ?? '' ?>" required><br><br>

    <label>Image:</label><br>
    <input type="file" name="imagePA" accept="image/*" <?= isset($product) ? '' : 'required' ?>><br><br>

    <label>Category:</label><br>
    <input type="text" name="categoryPA" value="<?= $product['categoryPA'] ?? '' ?>" required><br><br>

    <button type="submit" name="<?= isset($product) ? 'update' : 'add' ?>">
        <?= isset($product) ? 'Update Product' : 'Add Product' ?>
    </button>
</form>


<?php
if (isset($_GET['favorites'])):
?>
<hr>
<h2>Most Liked Products</h2>

<?php
$sql = "
SELECT 
    products.idPA,
    products.namePA,
    products.imagePA,
    COUNT(likes.id) AS total_likes
FROM products
LEFT JOIN likes ON likes.product_id = products.idPA
GROUP BY products.idPA
HAVING total_likes > 0
ORDER BY total_likes DESC
";

$resFav = $conn->query($sql);

if ($resFav->num_rows > 0) {
    echo "<table style='width: 60%; margin: auto;'>
            <tr>
                <th>Product</th>
                <th>Image</th>
                <th>Likes</th>
            </tr>";

    while ($row = $resFav->fetch_assoc()) {
        echo "
        <tr>
            <td style='text-align:center;'>{$row['namePA']}</td>
            <td style='text-align:center;'><img src='{$row['imagePA']}' width='80' style='border-radius:8px;'></td>
            <td style='font-weight:bold; text-align:center;'>❤️ {$row['total_likes']}</td>
        </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No product has been liked yet.</p>";
}
?>

<?php endif; ?>

<h2>Existing Products</h2>

<?php
$sql = "SELECT * FROM products ORDER BY idPA DESC";
$res = $conn->query($sql);

if ($res->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Sizes</th>
                <th>Category</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>";

    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['idPA']}</td>
                <td>{$row['namePA']}</td>
                <td>{$row['descriptionPA']}</td>
                <td>{$row['pricePA']}</td>
                <td>{$row['stockPA']}</td>
                <td>{$row['sizePA']}</td>
                <td>{$row['categoryPA']}</td>
                <td><img src='{$row['imagePA']}' width='80' style='border-radius:5px;'></td>
                <td>
                    <a href='adminpage.php?edit={$row['idPA']}'>Edit</a> |
                    <a href='adminpage.php?delete={$row['idPA']}' onclick=\"return confirm('Are you sure?')\">Delete</a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No products yet.</p>";
}
?>

</body>
</html>