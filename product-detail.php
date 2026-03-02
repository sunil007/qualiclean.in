<?php
$page_title = "Product Details - Qualiclean";
include 'includes/header.php';

$sku = isset($_GET['sku']) ? intval($_GET['sku']) : null;

// Load product from JSON
$product = null;
if ($sku && $sku > 0 && $sku <= 29) {
    $product = json_decode(file_get_contents("data/sku_" . $sku . ".json"), true);
}

if (!$product) {
    echo "<div class='container' style='padding: 40px 0;'><p>Product not found.</p></div>";
    include 'includes/footer.php';
    exit;
}

// Load related products from same category
$all_products = json_decode(file_get_contents('data/search.json'), true)['products'];
$related = array_filter($all_products, function($p) use ($product) {
    return $p['category'] === $product['category'] && $p['sku'] !== $product['sku'];
});
$related = array_splice(array_values($related), 0, 4);
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / 
            <a href="products.php?category=<?php echo urlencode($product['category']); ?>"><?php echo $product['category']; ?></a> / 
            <span><?php echo substr($product['title'], 0, 50); ?></span>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="product-detail">
        <div class="container">
            <div class="product-detail-wrapper">
                <div class="product-image-section">
                    <div class="product-main-image">
                        <img id="mainImage" src="<?php echo $product['imageFolder']; ?>/1.jpg" alt="<?php echo $product['title']; ?>" style="width: 100%; height: 400px; object-fit: cover; background-color: #f5f5f5;">
                    </div>
                    <div class="product-thumbnails">
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <div class="thumbnail <?php echo $i === 1 ? 'active' : ''; ?>" onclick="changeImage('<?php echo $product['imageFolder']; ?>/<?php echo $i; ?>.jpg')">
                                <img src="<?php echo $product['imageFolder']; ?>/<?php echo $i; ?>.jpg" alt="Image <?php echo $i; ?>" style="width: 100%; height: 80px; object-fit: cover;">
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="product-detail-info">
                    <h1><?php echo $product['title']; ?></h1>
                    
                    <div class="rating">
                        <i class="fas fa-star"></i>
                        <span><?php echo $product['rating']; ?> out of 5</span>
                        <span class="review-count">(<?php echo $product['reviews']; ?> reviews)</span>
                    </div>

                    <p class="description"><?php echo $product['description']; ?></p>

                    <div class="product-specs">
                        <h3>Key Features:</h3>
                        <ul>
                            <?php foreach ($product['bulletPoints'] as $point): ?>
                                <li><?php echo $point; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="product-specifications">
                        <h3>Specifications:</h3>
                        <table>
                            <tr>
                                <td><strong>Size:</strong></td>
                                <td><?php echo $product['size']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Weight:</strong></td>
                                <td><?php echo $product['weight']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Category:</strong></td>
                                <td><?php echo $product['category']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Material/Type:</strong></td>
                                <td><?php echo $product['material']; ?></td>
                            </tr>
                        </table>
                    </div>

                    <div class="quantity-section">
                        <label for="quantity">Quantity:</label>
                        <div class="quantity-input">
                            <button class="qty-btn" id="decrease-qty">−</button>
                            <input type="number" id="quantity" value="1" min="1">
                            <button class="qty-btn" id="increase-qty">+</button>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <a href="contact.php" class="btn btn-primary">
                            <i class="fas fa-envelope"></i> Make Inquiry
                        </a>
                        <a href="contact.php" class="btn btn-outline">
                            <i class="fas fa-phone"></i> Call Us
                        </a>
                    </div>

                    <div class="delivery-info">
                        <h3>Important Information:</h3>
                        <p>✓ Safe & Paraben-Free Formula</p>
                        <p>✓ High-Quality Cleaning Products</p>
                        <p>✓ Contact us for bulk orders and custom requirements</p>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <section class="related-products">
                <h2 class="section-title">Related Products</h2>
                <div class="products-grid">
                    <?php foreach ($related as $rel_product): ?>
                        <?php $rel_data = json_decode(file_get_contents("data/sku_" . $rel_product['sku'] . ".json"), true); ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $rel_data['imageFolder']; ?>/1.jpg" alt="<?php echo $rel_product['title']; ?>" style="width: 100%; height: 200px; object-fit: cover;">
                            </div>
                            <div class="product-info">
                                <h3><a href="product-detail.php?sku=<?php echo $rel_product['sku']; ?>"><?php echo substr($rel_product['title'], 0, 50); ?></a></h3>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <span><?php echo $rel_data['rating']; ?></span>
                                    <span>(<?php echo $rel_data['reviews']; ?> reviews)</span>
                                </div>
                                <a href="product-detail.php?sku=<?php echo $rel_product['sku']; ?>" class="btn btn-secondary">View Details</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </section>

    <script>
        function changeImage(imageSrc) {
            document.getElementById('mainImage').src = imageSrc;
            // Update active thumbnail
            document.querySelectorAll('.product-thumbnails .thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
            });
            event.target.closest('.thumbnail').classList.add('active');
        }

        document.getElementById('increase-qty').addEventListener('click', function() {
            document.getElementById('quantity').value = parseInt(document.getElementById('quantity').value) + 1;
        });

        document.getElementById('decrease-qty').addEventListener('click', function() {
            let qty = parseInt(document.getElementById('quantity').value);
            if (qty > 1) {
                document.getElementById('quantity').value = qty - 1;
            }
        });
    </script>

<?php include 'includes/footer.php'; ?>
