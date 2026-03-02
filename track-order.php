<?php
$page_title = "Track Order - Qualiclean";
include 'includes/header.php';
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / <span>Track Order</span>
        </div>
    </div>

    <!-- Content -->
    <section style="padding: 60px 0;">
        <div class="container" style="max-width: 600px;">
            <h1>Track Your Order</h1>

            <div style="background-color: #f9f9f9; padding: 30px; border-radius: 8px; margin-top: 40px;">
                <h2 style="text-align: center; margin-top: 0;">Enter Your Order Details</h2>
                
                <form method="POST" class="form">
                    <div class="form-group">
                        <label for="order-id">Order ID *</label>
                        <input type="text" id="order-id" name="order_id" placeholder="e.g., JN-123456" required>
                        <small style="color: #999; display: block; margin-top: 5px;">You'll find this in your confirmation email</small>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" style="padding: 12px;">Track Order</button>
                </form>

                <hr style="margin: 30px 0; border: none; border-top: 1px solid #e0e0e0;">

                <h3>Sample Tracking Information</h3>
                <div style="background-color: white; padding: 20px; border-radius: 5px;">
                    <p><strong>Order ID:</strong> JN-123456</p>
                    <p><strong>Status:</strong> <span style="background-color: #e8f4f8; padding: 3px 8px; border-radius: 3px; color: #0066cc;">In Transit</span></p>
                    
                    <div style="margin-top: 20px;">
                        <h4>Tracking Timeline:</h4>
                        <div style="margin-top: 15px;">
                            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                                <div style="width: 20px; height: 20px; background-color: #28a745; border-radius: 50%;"></div>
                                <div>
                                    <p style="margin: 0; font-weight: 600;">Order Confirmed</p>
                                    <small style="color: #999;">Feb 20, 2026 - 2:30 PM</small>
                                </div>
                            </div>
                            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                                <div style="width: 20px; height: 20px; background-color: #28a745; border-radius: 50%;"></div>
                                <div>
                                    <p style="margin: 0; font-weight: 600;">Order Dispatched</p>
                                    <small style="color: #999;">Feb 21, 2026 - 10:00 AM</small>
                                </div>
                            </div>
                            <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                                <div style="width: 20px; height: 20px; background-color: #ffc107; border-radius: 50%;"></div>
                                <div>
                                    <p style="margin: 0; font-weight: 600;">In Transit</p>
                                    <small style="color: #999;">Estimated delivery: Feb 24, 2026</small>
                                </div>
                            </div>
                            <div style="display: flex; gap: 15px;">
                                <div style="width: 20px; height: 20px; background-color: #ddd; border-radius: 50%;"></div>
                                <div>
                                    <p style="margin: 0; color: #999;">Out for Delivery</p>
                                    <small style="color: #999;">Pending</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <p style="margin-top: 20px;"><strong>Tracking Number:</strong> courier123456789</p>
                </div>
            </div>

            <div style="background-color: #e8f5e9; padding: 15px; border-radius: 5px; margin-top: 30px; border-left: 4px solid #28a745;">
                <p style="margin: 0;">
                    <strong>Need help?</strong> Contact us at <a href="mailto:hello@justnuts.co">hello@justnuts.co</a> or call <a href="tel:+919099844844">+91-9099844844</a>
                </p>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
