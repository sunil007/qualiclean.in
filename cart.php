<?php
$page_title = "Shopping Cart - Qualiclean";
include 'includes/header.php';

// Sample cart items
$cart_items = [
    ['id' => 1, 'name' => 'Premium Almonds', 'price' => 650, 'quantity' => 2],
    ['id' => 2, 'name' => 'Organic Cashews', 'price' => 750, 'quantity' => 1],
];

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping = $subtotal > 2500 ? 0 : 100;
$tax = ($subtotal * 5) / 100;
$total = $subtotal + $shipping + $tax;
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / <span>Shopping Cart</span>
        </div>
    </div>

    <!-- Cart Section -->
    <section class="cart-section">
        <div class="container">
            <h1>Shopping Cart</h1>

            <div class="cart-wrapper">
                <div class="cart-items">
                    <?php if (count($cart_items) > 0): ?>
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td><?php echo $item['name']; ?></td>
                                        <td>₹<?php echo $item['price']; ?></td>
                                        <td>
                                            <input type="number" value="<?php echo $item['quantity']; ?>" min="1" class="qty-input">
                                        </td>
                                        <td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
                                        <td>
                                            <button class="btn-remove">Remove</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="empty-cart">Your cart is empty. <a href="products.php">Continue Shopping</a></p>
                    <?php endif; ?>
                </div>

                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>₹<?php echo $subtotal; ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span><?php echo $shipping == 0 ? 'FREE' : '₹' . $shipping; ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (5%):</span>
                        <span>₹<?php echo round($tax); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>₹<?php echo round($total); ?></span>
                    </div>
                    <?php if ($subtotal < 2500): ?>
                        <p class="shipping-notice">Free shipping on orders over ₹2500</p>
                    <?php endif; ?>
                    <a href="checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                    <a href="products.php" class="btn btn-outline btn-block">Continue Shopping</a>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
