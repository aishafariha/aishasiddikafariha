<?php 
include 'header.php'; 

// ====================== PLACE ORDER ======================
if(isset($_POST['place_order'])){
    $name    = $conn->real_escape_string($_POST['name']);
    $email   = $conn->real_escape_string($_POST['email']);
    $phone   = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    
    $total = 0;
    $order_items = [];

    if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key => $item){
            // Fix: Ensure item is array
            if(!is_array($item)) continue;

            $res = $conn->query("SELECT name, price FROM products WHERE id = " . (int)$item['id']);
            
            if($res && $res->num_rows > 0){
                $p = $res->fetch_assoc();
                $price = (int)$p['price'];
                $subtotal = $price * $item['qty'];
                $total += $subtotal;

                $order_items[] = [
                    'product' => $p['name'],
                    'size'    => $item['size'],
                    'qty'     => $item['qty'],
                    'price'   => $price
                ];
            }
        }
    }

    $items_json = $conn->real_escape_string(json_encode($order_items));

    $sql = "INSERT INTO orders (customer_name, email, phone, address, total_amount, order_items) 
            VALUES ('$name', '$email', '$phone', '$address', $total, '$items_json')";

    if($conn->query($sql)){
        unset($_SESSION['cart']);   // Clear cart after order
        echo "<div style='text-align:center; margin:100px auto; max-width:700px;'>
                <h2 style='color:#4ade80;'>✅ Order Placed Successfully!</h2>
                <p style='font-size:1.4rem; margin:25px 0;'>Thank you for shopping with LAZ Fashion.<br>We will contact you soon for delivery.</p>
                <a href='index.php' style='background:#ffd700; color:#000; padding:16px 45px; border-radius:50px; text-decoration:none; font-size:1.2rem;'>Return to Home</a>
              </div>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: Could not place order. Please try again.</p>";
    }
} 
else {
    // ====================== SHOW CHECKOUT FORM ======================
    $total = 0;
    $cart_items = [];

    if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $key => $item){
            if(!is_array($item)) continue;

            $res = $conn->query("SELECT name, price FROM products WHERE id = " . (int)$item['id']);
            if($res && $res->num_rows > 0){
                $p = $res->fetch_assoc();
                $subtotal = (int)$p['price'] * $item['qty'];
                $total += $subtotal;

                $cart_items[] = [
                    'name' => $p['name'],
                    'size' => $item['size'],
                    'qty'  => $item['qty'],
                    'price'=> (int)$p['price'],
                    'subtotal' => $subtotal
                ];
            }
        }
    }
?>

<div style="max-width:800px; margin:50px auto; padding:30px; background:#111; border-radius:20px;">
    <h2 style="text-align:center; color:#ffd700; margin-bottom:30px;">Checkout</h2>

    <?php if(empty($cart_items)): ?>
        <p style="text-align:center; color:#aaa; font-size:1.4rem;">Your cart is empty.</p>
    <?php else: ?>

        <table border="1" cellpadding="12" cellspacing="0" width="100%" style="background:#1a1a1a; border-color:#444; margin-bottom:30px;">
            <tr style="background:#222;">
                <th>Product</th>
                <th>Size</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach($cart_items as $item): ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo htmlspecialchars($item['size']); ?></td>
                <td>৳ <?php echo $item['price']; ?></td>
                <td><?php echo $item['qty']; ?></td>
                <td>৳ <?php echo $item['subtotal']; ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div style="text-align:right; font-size:1.6rem; margin-bottom:30px;">
            <strong>Total: ৳ <?php echo $total; ?></strong>
        </div>

        <form method="POST">
            <input type="hidden" name="total" value="<?php echo $total; ?>">

            <label>Full Name *</label><br>
            <input type="text" name="name" required style="width:100%; padding:12px; margin:8px 0; background:#222; border:1px solid #555; color:#fff; border-radius:8px;">

            <label>Email Address *</label><br>
            <input type="email" name="email" required style="width:100%; padding:12px; margin:8px 0; background:#222; border:1px solid #555; color:#fff; border-radius:8px;">

            <label>Phone Number *</label><br>
            <input type="text" name="phone" required style="width:100%; padding:12px; margin:8px 0; background:#222; border:1px solid #555; color:#fff; border-radius:8px;">

            <label>Full Delivery Address *</label><br>
            <textarea name="address" required rows="4" style="width:100%; padding:12px; margin:8px 0; background:#222; border:1px solid #555; color:#fff; border-radius:8px;"></textarea>

            <button type="submit" name="place_order" 
                    style="background:#ffd700; color:#000; padding:18px; width:100%; border:none; border-radius:50px; font-size:1.3rem; font-weight:bold; margin-top:25px; cursor:pointer;">
                Place Order Now
            </button>
        </form>

    <?php endif; ?>
</div>

<?php } ?>

<?php include 'footer.php'; ?>