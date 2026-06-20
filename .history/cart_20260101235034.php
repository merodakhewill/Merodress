<?php
session_start();
include 'connect.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id'])) {
    echo "<p>No user connected</p>";
    exit;
}

$customer_id = $_SESSION['id'];
?>
<html>
<head>
    <title>Your Cart</title>
    <style>

/* ------ GLOBAL ------ */
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, rgb(250, 247, 179), rgba(218, 241, 139, 1));
    margin: 0;
    padding: 20px;
    color: #333;
}

/* ------ USER INFO ------ */
p strong {
    color: #064FE1;
}

/* ------ TABLE CART ------ */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

th {
    background: linear-gradient(to right, rgba(6,79,225,0.7), rgba(78,179,233,0.8));
    color: white;
    padding: 12px;
    text-align: left;
    font-size: 16px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

/* Images du panier */
td img {
    border-radius: 6px;
    transition: 0.2s;
}
td img:hover {
    transform: scale(1.05);
}

/* Boutons */
button {
    padding: 6px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.2s;
}

/* Bouton OK */
input[type="number"] {
    padding: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

/* Delete button */
td button {
    background: red;
    border: none;
    color: white;
}
td button:hover {
    background: darkred;
}

/* ------ TOTAL PRICE ------ */
.total {
    font-size: 20px;
    font-weight: bold;
    margin-top: 25px;
}

/* ------ VALIDATE ORDER BUTTON ------ */
form[action="validateOrder.php"] button {
    background: #118b35;
    padding: 12px 20px;
    font-size: 18px;
    border-radius: 6px;
}
form[action="validateOrder.php"] button:hover {
    background: #0e742c;
}

</style>

</head>
<body>

<!-- Infos utilisateur -->
<p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['name']); ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']); ?></p>
<hr><br>
<hr>
<p>
    <a href="orderHistory.php" 
       style="display:inline-block; padding:10px 15px; background:#064FE1; color:white; text-decoration:none; border-radius:5px;">
       View Your Order History
    </a>
</p>

<h2>Your Cart</h2>

<?php
// Récupérer les produits dans le panier
$sql = "SELECT cart.idC AS cart_id, cart.quantity, cart.total_price, cart.size,
            products.idPA AS product_id,
            products.namePA, products.imagePA, products.pricePA, products.stockPA, products.sizePA
        FROM cart
        INNER JOIN products ON cart.product_id = products.idPA
        WHERE cart.customer_id = $customer_id";

$result = $conn->query($sql);

$total_general = 0;

if ($result->num_rows > 0):
?>

<!-- Table des produits -->
<table border="1" cellpadding="10" cellspacing="0" style="border-collapse:collapse; width:100%;">
    <tr style="background:#f2f2f2;">
        <th>Image</th>
        <th>Product Name</th>
        <th>Unit Price</th>
        <th>Size</th>
        <th>Quantity</th>
        <th>Total Price</th>
        <th>Remove</th>
    </tr>

<?php
while ($row = $result->fetch_assoc()):
    $total_general += $row['total_price'];
    $sizes = explode(" ", $row['sizePA']);
?>
    <tr>
        <td><img src="<?= htmlspecialchars($row['imagePA']) ?>" width="80" style="border-radius:5px;"></td>
        <td><?= htmlspecialchars($row['namePA']) ?></td>
        <td><?= htmlspecialchars($row['pricePA']) ?> $</td>
        <td>
            <form method="POST" action="updateSize.php">
                <input type="hidden" name="cart_id" value="<?= $row['cart_id']; ?>">
                <select name="size" onchange="this.form.submit()">
                    <?php foreach ($sizes as $s): ?>
                        <option value="<?= $s ?>" <?= ($row['size'] == $s) ? 'selected' : '' ?>>
                            <?= $s ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </td>
        <td>
            <form method="POST" action="updateQuantity.php">
                <input type="hidden" name="cart_id" value="<?= $row['cart_id']; ?>">
                <input type="number" name="quantity" min="1" max="<?= $row['stockPA']; ?>" value="<?= $row['quantity']; ?>" style="width:60px;">
                <button type="submit">OK</button>
            </form>
        </td>
        <td style="font-weight:bold;"><?= htmlspecialchars($row['total_price']); ?> $</td>
        <td>
            <form method="POST" action="deleteFromCart.php">
                <input type="hidden" name="cart_id" value="<?= $row['cart_id']; ?>">
                <button type="submit" style="background:red; color:white; border:none; padding:6px 12px; cursor:pointer;">Delete</button>
            </form>
        </td>
    </tr>
<?php endwhile; ?>

</table>

<!-- Total général -->
<p style='font-size:18px; font-weight:bold; margin-top:20px;'>Total Price: <?= $total_general ?> $</p>

<!-- Valider la commande -->
<form method="POST" action="validateOrder.php">
    <button type="submit" style="margin-top:20px; padding:10px 20px; font-size:18px; background:green; color:white; border:none; cursor:pointer;">
        Validate Order
    </button>
</form>

<?php
else:
    echo "<p>Your cart is empty.</p>";
endif;

$conn->close();
?>

</body>
</html>
