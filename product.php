<?php 
include 'header.php'; 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result->fetch_assoc();

if(!$product) {
    echo "<h2 style='text-align:center; color:red; margin:50px;'>Product not found!</h2>";
    include 'footer.php';
    exit;
}

// For image slider
$images = [$product['image'], $product['image']];

// Get available sizes as array
$sizes = array_map('trim', explode(',', $product['size']));
?>

<div class="detail-container">
    <!-- Image Section with Left / Right Arrow -->
    <div class="detail-image">
        <img id="mainImage" src="<?php echo $images[0]; ?>" alt="<?php echo $product['name']; ?>">
        <div class="slider-arrow left" onclick="prevImage()">‹</div>
        <div class="slider-arrow right" onclick="nextImage()">›</div>
    </div>

    <!-- Product Details -->
    <div class="detail-info">
        <h1 style="color:#ffd700; font-family:'Playfair Display',serif;"><?php echo $product['name']; ?></h1>
        
        <p style="font-size:1.8rem; color:#ffd700; margin:15px 0;">
            ৳ <?php echo $product['price']; ?>
        </p>

        <p><strong>Category:</strong> <?php echo ucfirst($product['category']); ?></p>
        <p><strong>Stock Available:</strong> <?php echo $product['stock']; ?> pieces</p>

        <!-- Size Selection Buttons -->
        <div style="margin:25px 0;">
            <strong>Select Size:</strong><br><br>
            <?php foreach($sizes as $size): ?>
                <button type="button" 
                        class="size-btn" 
                        onclick="selectSize(this)" 
                        data-size="<?php echo htmlspecialchars($size); ?>">
                    <?php echo htmlspecialchars($size); ?>
                </button>
            <?php endforeach; ?>
        </div>

        <input type="hidden" id="selected_size" name="size" value="">

        <div style="margin:25px 0; line-height:1.8;">
            Premium quality lifestyle clothing from LAZ – Bangladesh's favorite fashion brand.
        </div>

        <!-- Add to Cart Form -->
        <form action="cart.php" method="POST" id="addToCartForm">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="size" id="form_size" value="">
            <button type="submit" name="add" class="add-to-cart" onclick="return validateSize()">
                Add to Cart & Buy Now
            </button>
        </form>

        <a href="shop.php" style="color:#ffd700; display:block; margin-top:25px; font-size:1.1rem;">
            ← Back to All Products
        </a>
    </div>
</div>

<!-- JavaScript -->
<script>
let current = 0;
const images = <?php echo json_encode($images); ?>;

function showImage() {
    document.getElementById('mainImage').src = images[current];
}

function nextImage() {
    current = (current + 1) % images.length;
    showImage();
}

function prevImage() {
    current = (current - 1 + images.length) % images.length;
    showImage();
}

// Size Selection
function selectSize(btn) {
    // Remove active class from all buttons
    document.querySelectorAll('.size-btn').forEach(b => {
        b.style.background = '#333';
        b.style.color = '#fff';
    });
    
    // Activate selected button
    btn.style.background = '#ffd700';
    btn.style.color = '#000';
    
    // Store selected size
    document.getElementById('selected_size').value = btn.getAttribute('data-size');
    document.getElementById('form_size').value = btn.getAttribute('data-size');
}

function validateSize() {
    const selectedSize = document.getElementById('form_size').value;
    if (!selectedSize) {
        alert("Please select a size before adding to cart!");
        return false;
    }
    return true;
}
</script>

<?php include 'footer.php'; ?>