<?php
$page_title = "Qualiclean - Professional Cleaning Solutions";
include 'includes/header.php';

// Load categories from JSON
$categories = json_decode(file_get_contents('data/categories.json'), true)['categories'];

// Load all products
$search_data = json_decode(file_get_contents('data/search.json'), true)['products'];

// Get featured products from each category
$featured_products = [];
foreach ($categories as $category) {
    foreach ($category['skus'] as $sku) {
        if (count($featured_products) < 8) {
            $product = json_decode(file_get_contents("data/sku_" . $sku . ".json"), true);
            $featured_products[] = $product;
        }
    }
}
?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>Professional Cleaning Solutions</h2>
            <p>Discover our premium collection of cleaning products trusted by thousands of homes</p>
            <a href="products.php" class="btn btn-primary">Shop All Products</a>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title">Shop By Category</h2>
            <div class="categories-grid">
                <?php foreach ($categories as $category): ?>
                    <a href="products.php?category=<?php echo urlencode($category['name']); ?>" class="category-card">
                        <div class="category-image">
                            <div class="placeholder-image">
                                <i class="<?php echo $category['icon']; ?>"></i>
                            </div>
                        </div>
                        <h3><?php echo $category['name']; ?></h3>
                        <p><?php echo substr($category['description'], 0, 50) . '...'; ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Featured Products</h2>
            <div class="products-grid">
                <?php foreach (array_slice($featured_products, 0, 8) as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <div class="placeholder-image">
                                <i class="fas fa-bottle"></i>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><a href="product-detail.php?sku=<?php echo $product['sku']; ?>"><?php echo substr($product['title'], 0, 50); ?></a></h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <span><?php echo $product['rating']; ?></span>
                            </div>
                            <a href="product-detail.php?sku=<?php echo $product['sku']; ?>" class="btn btn-secondary">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <h2 class="section-title">Why Choose Qualiclean?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-check-circle"></i>
                    <h3>Premium Quality</h3>
                    <p>High-performance cleaning products trusted by thousands of families.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-leaf"></i>
                    <h3>Safe & Eco-Friendly</h3>
                    <p>Paraben-free, phosphate-free formulas safe for your family and the environment.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-star"></i>
                    <h3>Proven Results</h3>
                    <p>Powerful cleaning action with gentle care - proven by thousands of reviews.</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-truck"></i>
                    <h3>Fast Delivery</h3>
                    <p>Quick and reliable delivery across multiple locations to your doorstep.</p>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
