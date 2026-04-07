<?php 
include 'header.php'; 

// ====================== ADD TO CART LOGIC (Safe) ======================
if(isset($_POST['add'])){
    $id = (int)$_POST['id'];
    $size = isset($_POST['size']) && !empty($_POST['size']) ? $conn->real_escape_string($_POST['size']) : 'Not Selected';
    
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    
    $key = $id . '_' . $size;
    
    if(isset($_SESSION['cart'][$key]) && is_array($_SESSION['cart'][$key])){
        $_SESSION['cart'][$key]['qty']++;
    } else {
        $_SESSION['cart'][$key] = [
            'id'   => $id,
            'size' => $size,
            'qty'  => 1
        ];
    }
    echo "<script>alert('Added to Cart! Size: " . htmlspecialchars($size) . "');</script>";
}

// ====================== DISPLAY CART ======================
$total = 0;
?>

<div style="max-width:1200px; margin:40px auto; padding:20px;">
    <h2 style="text-align:center; color:#ffd700; margin-bottom:30px;">Your Shopping Cart</h2>

    <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
        
        <table border="1" cellpadding="15" cellspacing="0" width="100%" style="background:#111; border-color:#444;">
            <tr style="background:#222;">
                <th>Product</th>
                <th>Size</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
            
            <?php 
            foreach($_SESSION['cart'] as $key => $item){
                
                // Fix: Ensure $item is an array
                if(!is_array($item)){
                    continue;   // Skip corrupted entries
                }
                
                $res = $conn->query("SELECT * FROM products WHERE id = " . (int)$item['id']);
                
                if($res && $res->num_rows > 0){
                    $p = $res->fetch_assoc();
                    $price = (int)$p['price'];
                } else {
                    $p = ['name' => 'Product Not Found', 'price' => 0];
                    $price = 0;
                }
                
                $subtotal = $price * $item['qty'];
                $total += $subtotal;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><strong><?php echo htmlspecialchars($item['size']); ?></strong></td>
                    <td>৳ <?php echo $price; ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td>৳ <?php echo $subtotal; ?></td>
                </tr>
            <?php } ?>
        </table>

        <div style="text-align:right; margin:40px 0; font-size:1.5rem;">
            <strong>Total Amount: <span style="color:#ffd700;">৳ <?php echo $total; ?></span></strong>
        </div>

        <div style="text-align:center;">
            <a href="checkout.php" 
               style="background:#ffd700; color:#000; padding:18px 50px; border-radius:50px; text-decoration:none; font-size:1.3rem; font-weight:bold;">
                Proceed to Checkout
            </a>
        </div>

    <?php else: ?>
        <p style='text-align:center; font-size:1.6rem; color:#aaa; margin:50px 0;'>Your cart is empty.</p>
        <div style='text-align:center;'>
            <a href='shop.php' style='color:#ffd700; font-size:1.3rem;'>← Continue Shopping</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>