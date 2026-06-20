<?php
include 'connect.php';

// Construire la condition SQL selon category et subcategory
$where = [];
if (!empty($category) && !empty($subcategory)) {
    $fullCategory = $category . ', ' . $subcategory;
    $where[] = "categoryPA = '" . $conn->real_escape_string($fullCategory) . "'";
}

$sql = "SELECT idPA, namePA, imagePA, pricePA, stockPA, sizePA, categoryPA, descriptionPA FROM products";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>
        <div class="product" id="product-<?= $row['idPA'] ?>">
            <div class="it">
                <img src="<?=htmlspecialchars($row['imagePA'])?>" alt="dress" class="image">
                <div class="trait"></div>
                <p class="carac" style="font-size: 20px"><strong><?=htmlspecialchars($row['namePA'])?></strong></p>
                <p class="carac" style="margin-top: -5px;">Price: <?=htmlspecialchars($row['pricePA'])?>$</p>
                <p class="carac" style="margin-top: -5px;">Stock: <?=htmlspecialchars($row['stockPA'])?></p>
                <img src="Cœur blanc sur fond transparent.png" alt="coeur" class="heart" data-product-id="<?= $row['idPA'] ?>">
                <form method="POST" action="addToCart.php" style="display:inline; margin:0; padding:0">
                    <input type="hidden" name="product_id" value="<?= $row['idPA'] ?>">
                    <input type="image" src="Copilot_20251020_223401.png" alt="Ajouter au panier" class="holdit">
                </form>
                <img src="Copilot_20251022_222600.png" alt="plis" class="plus" onclick="changeContain(this)">
            </div>
            <div class="newit" style="display:none; height: 400px">
                <p style="text-align: center">Available sizes<hr class="newline"></p>
                <p class="sizec" style="text-align: center"><?=htmlspecialchars($row['sizePA'])?></p>
                <p style="text-align: center">Category: <?=htmlspecialchars($row['categoryPA'])?><hr class="newline2" style="margin-left: 28px"></p>
                <p style="text-align: center"><?=htmlspecialchars($row['descriptionPA'])?></p>
                <img src="Copilot_20251023_013047.png" alt="cOut" onclick="reshow(this)" class="cdOut" style="margin-top: 55px">
            </div>
        </div>
        <?php
    }
} else {
    echo "<p style='text-align:center'>No products in this category.</p>";
}

$conn->close();
?>
