<?php
$page_title = "Our Products - Qualiclean";
include 'includes/header.php';

// Load categories and products from JSON
$categories_data = json_decode(file_get_contents('data/categories.json'), true)['categories'];
$search_data = json_decode(file_get_contents('data/search.json'), true)['products'];

$category = isset($_GET['category']) ? trim($_GET['category']) : 'all';

// Get products for selected category
$products = [];
if ($category !== 'all') {
    // Find category SKUs
    $category_obj = null;
    foreach ($categories_data as $cat) {
        if ($cat['name'] === $category) {
            $category_obj = $cat;
            break;
        }
    }
    
    if ($category_obj) {
        foreach ($category_obj['skus'] as $sku) {
            $product = json_decode(file_get_contents("data/sku_" . $sku . ".json"), true);
            $products[] = $product;
        }
    }
} else {
    // Load all products
    for ($i = 1; $i <= 29; $i++) {
        $product = json_decode(file_get_contents("data/sku_" . $i . ".json"), true);
        $products[] = $product;
    }
}

// Handle sorting
if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
    if ($sort === 'price-low') {
        usort($products, function($a, $b) { return $a['price'] - $b['price']; });
    } elseif ($sort === 'price-high') {
        usort($products, function($a, $b) { return $b['price'] - $a['price']; });
    } elseif ($sort === 'rating') {
        usort($products, function($a, $b) { return $b['rating'] - $a['rating']; });
    }
}
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / 
            <span><?php echo $category === 'all' ? 'All Products' : $category; ?></span>
        </div>
    </div>

    <!-- Products Section -->
    <section class="products-section">
        <div class="container">
            <div class="products-header">
                <h1><?php echo $category === 'all' ? 'All Products' : $category; ?></h1>
                <div class="sort-filter">
                    <form method="GET" style="display: inline;">
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                        <select name="sort" id="sort-by" onchange="this.form.submit()">
                            <option value="">Sort By</option>
                            <option value="rating" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'rating' ? 'selected' : ''; ?>>Rating: High to Low</option>
                        </select>
                    </form>
                </div>
            </div>

            <?php if (count($products) > 0): ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <div class="placeholder-image">
                                    <i class="fas fa-bottle"></i>
                                </div>
                            </div>
                            <div class="product-info">
                                <h3><a href="product-detail.php?sku=<?php echo $product['sku']; ?>"><?php echo substr($product['title'], 0, 60); ?></a></h3>
                                <div class="rating">
                                    <i class="fas fa-star"></i>
                                    <span><?php echo $product['rating']; ?></span> (<?php echo $product['reviews']; ?> reviews)
                                </div>
                                <a href="product-detail.php?sku=<?php echo $product['sku']; ?>" class="btn btn-secondary">
                                    View Details
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-products">No products found in this category.</p>
            <?php endif; ?>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
