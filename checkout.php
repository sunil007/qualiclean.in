<?php
$page_title = "Checkout - Qualiclean";
include 'includes/header.php';
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / 
            <a href="cart.php">Cart</a> / 
            <span>Checkout</span>
        </div>
    </div>

    <!-- Checkout Section -->
    <section class="checkout-section" style="padding: 40px 0;">
        <div class="container">
            <h1>Checkout</h1>
            
            <div class="checkout-wrapper" style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
                
                <!-- Billing Form -->
                <div class="billing-form">
                    <h2>Billing Information</h2>
                    <form method="POST" action="#" class="form">
                        <div class="form-group">
                            <label for="fname">First Name *</label>
                            <input type="text" id="fname" name="fname" required>
                        </div>
                        <div class="form-group">
                            <label for="lname">Last Name *</label>
                            <input type="text" id="lname" name="lname" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Street Address *</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required>
                        </div>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div class="form-group">
                                <label for="state">State *</label>
                                <input type="text" id="state" name="state" required>
                            </div>
                            <div class="form-group">
                                <label for="zip">Postal Code *</label>
                                <input type="text" id="zip" name="zip" required>
                            </div>
                        </div>

                        <h2 style="margin-top: 40px; margin-bottom: 20px;">Payment Method</h2>
                        <div style="margin-bottom: 20px;">
                            <label style="display: flex; align-items: center; margin-bottom: 15px; cursor: pointer;">
                                <input type="radio" name="payment" value="card" checked>
                                <span style="margin-left: 10px;">Credit/Debit Card</span>
                            </label>
                            <label style="display: flex; align-items: center; margin-bottom: 15px; cursor: pointer;">
                                <input type="radio" name="payment" value="upi">
                                <span style="margin-left: 10px;">UPI</span>
                            </label>
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="radio" name="payment" value="cod">
                                <span style="margin-left: 10px;">Cash on Delivery</span>
                            </label>
                        </div>

                        <div class="form-group">
                            <label style="display: flex; align-items: center; cursor: pointer;">
                                <input type="checkbox" name="terms" required>
                                <span style="margin-left: 8px;">I agree to the Terms & Conditions</span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" style="padding: 15px; font-size: 1.1rem;">
                            Place Order
                        </button>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-items" style="margin-bottom: 20px; max-height: 250px; overflow-y: auto;">
                        <div class="summary-item" style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e0e0e0;">
                            <span>Premium Almonds × 2</span>
                            <span>₹1300</span>
                        </div>
                        <div class="summary-item" style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #e0e0e0;">
                            <span>Organic Cashews × 1</span>
                            <span>₹750</span>
                        </div>
                    </div>

                    <div style="background-color: #f9f9f9; padding: 20px; border-radius: 5px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span>Subtotal:</span>
                            <span>₹2050</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span>Shipping:</span>
                            <span style="color: #28a745;">FREE</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <span>Tax (5%):</span>
                            <span>₹103</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 700; color: #8B4513; border-top: 2px solid #e0e0e0; padding-top: 15px;">
                            <span>Total:</span>
                            <span>₹2153</span>
                        </div>
                    </div>

                    <div style="background-color: #e8f4f8; padding: 15px; border-radius: 5px; margin-top: 20px; border-left: 4px solid #17a2b8;">
                        <p style="margin: 0; font-size: 0.9rem;">
                            <strong>✓</strong> Secure payment with SSL encryption<br>
                            <strong>✓</strong> Order tracking included<br>
                            <strong>✓</strong> 7-day money-back guarantee
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
