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
</head>
<body>

<h2>Admin Login</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit" name="login">Login</button>
</form>

<p>No account? <a href="adminRegister.php">Create admin account</a></p>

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
</head>
<body>

<h1>Admin Panel</h1>
<a href="adminpage.php?logout=1">Logout</a>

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

<hr>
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