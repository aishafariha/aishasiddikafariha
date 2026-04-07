<?php include 'header.php'; ?>

<div style="text-align:center; padding:60px 20px; background:#111;">
    <h1 style="font-family:'Playfair Display',serif; color:#ffd700; font-size:3rem;">Our Collection</h1>
    <p style="font-size:1.3rem; color:#aaa;">Lifestyle & Premium Clothing Brand in Bangladesh</p>
</div>

<!-- Category Filter -->
<div style="text-align:center; padding:20px; background:#1a1a1a;">
    <a href="shop.php" style="margin:0 15px; color:#ffd700; font-weight:500;">All</a> |
    <a href="shop.php?cat=kurti" style="margin:0 15px; color:#ffd700; font-weight:500;">Kurti</a> |
    <a href="shop.php?cat=tops" style="margin:0 15px; color:#ffd700; font-weight:500;">Tops</a> |
    <a href="shop.php?cat=pajama" style="margin:0 15px; color:#ffd700; font-weight:500;">Pajama</a> |
    <a href="shop.php?cat=panjabi" style="margin:0 15px; color:#ffd700; font-weight:500;">Panjabi</a> |
    <a href="shop.php?cat=saree" style="margin:0 15px; color:#ffd700; font-weight:500;">Saree</a>
</div>

<div class="product-grid">
<?php
$cat = isset($_GET['cat']) ? $conn->real_escape_string($_GET['cat']) : '';

$sql = "SELECT * FROM products";
if($cat) {
    $sql .= " WHERE category = '$cat'";
}
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
?>
    <a href="product.php?id=<?php echo $row['id']; ?>" style="text-decoration:none; color:inherit;">
        <div class="product">
            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <div class="product-info">
                <h3><?php echo $row['name']; ?></h3>
                <p style="color:#ffd700; font-size:1.4rem; margin:8px 0;">৳ <?php echo $row['price']; ?></p>
                <p><strong>Size:</strong> <?php echo $row['size']; ?></p>
                <p><strong>Stock:</strong> <?php echo $row['stock']; ?> left</p>
            </div>
        </div>
    </a>
<?php } ?>
</div>

<?php include 'footer.php'; ?>