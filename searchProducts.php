<?php
include 'connect.php';


$search = $conn->real_escape_string($_POST['query']);


$sql = "SELECT * FROM products 
        WHERE namePA LIKE '%$search%' 
        OR categoryPA LIKE '%$search%' 
        OR descriptionPA LIKE '%$search%'";


$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>
        <a href="globalproduct.php#product-<?= $row['idPA'] ?>" class="search-item">
            <div class="search-product">
                <img src="<?= htmlspecialchars($row['imagePA']) ?>" alt="<?= htmlspecialchars($row['namePA']) ?>">
                <div>
                    <h4><?= htmlspecialchars($row['namePA']) ?></h4>
                    <p><?= htmlspecialchars($row['pricePA']) ?> $</p>
                </div>
            </div>
        </a>
        <?php
    }
} else {
    echo "<p style='padding:10px;'>No product found</p>";
}
?>
