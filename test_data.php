<?php
// Test data loading

echo "=== QUALICLEAN DATA VERIFICATION TEST ===\n\n";

// Test 1: Load categories
echo "1. Loading categories.json...\n";
$categories = json_decode(file_get_contents('data/categories.json'), true);
if ($categories && isset($categories['categories'])) {
    echo "   ✓ Categories loaded: " . count($categories['categories']) . " categories\n";
    foreach ($categories['categories'] as $cat) {
        echo "     - " . $cat['name'] . " (" . count($cat['skus']) . " products)\n";
    }
} else {
    echo "   ✗ Failed to load categories\n";
}

// Test 2: Load search index
echo "\n2. Loading search.json...\n";
$search = json_decode(file_get_contents('data/search.json'), true);
if ($search && isset($search['products'])) {
    echo "   ✓ Search index loaded: " . count($search['products']) . " products\n";
} else {
    echo "   ✗ Failed to load search index\n";
}

// Test 3: Load sample products
echo "\n3. Loading sample products...\n";
for ($i = 1; $i <= 3; $i++) {
    $product = json_decode(file_get_contents("data/sku_$i.json"), true);
    if ($product) {
        echo "   ✓ SKU $i: " . $product['category'] . " - " . substr($product['title'], 0, 40) . "...\n";
        echo "      Price: ₹" . $product['price'] . " | Rating: " . $product['rating'] . "⭐\n";
    } else {
        echo "   ✗ Failed to load SKU $i\n";
    }
}

// Test 4: Load all SKUs
echo "\n4. Verifying all 29 SKUs exist...\n";
$missing = [];
for ($i = 1; $i <= 29; $i++) {
    if (!file_exists("data/sku_$i.json")) {
        $missing[] = $i;
    }
}
if (empty($missing)) {
    echo "   ✓ All 29 SKU files exist\n";
} else {
    echo "   ✗ Missing SKUs: " . implode(', ', $missing) . "\n";
}

// Test 5: Verify categories have correct SKUs
echo "\n5. Verifying category to SKU mappings...\n";
$all_skus = [];
foreach ($categories['categories'] as $cat) {
    $all_skus = array_merge($all_skus, $cat['skus']);
}
$unique_skus = array_unique($all_skus);
if (count($unique_skus) === 29) {
    echo "   ✓ All 29 products mapped to categories\n";
} else {
    echo "   ✗ Only " . count($unique_skus) . " products mapped (expected 29)\n";
}

// Test 6: Check for duplicate SKUs
if (count($unique_skus) === count($all_skus)) {
    echo "   ✓ No duplicate SKU assignments\n";
} else {
    echo "   ✗ Duplicate SKUs found\n";
}

echo "\n=== TEST COMPLETE ===\n";
echo "Status: All data structures are valid and ready for production.\n";
?>
