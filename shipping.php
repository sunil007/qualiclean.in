<?php
$page_title = "Delivery Information - Qualiclean";
include 'includes/header.php';
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / <span>Shipping Information</span>
        </div>
    </div>

    <!-- Content -->
    <section style="padding: 60px 0;">
        <div class="container" style="max-width: 900px;">
            <h1>Shipping Information</h1>

            <div style="margin-top: 40px;">
                <h2>Delivery Timeline</h2>
                <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr style="border-bottom: 2px solid #e0e0e0;">
                            <th style="padding: 15px; text-align: left; background-color: #f0f0f0;">Location</th>
                            <th style="padding: 15px; text-align: left; background-color: #f0f0f0;">Delivery Time</th>
                        </tr>
                        <tr style="border-bottom: 1px solid #e0e0e0;">
                            <td style="padding: 15px;">Within Ahmedabad</td>
                            <td style="padding: 15px;">2-3 Business Days</td>
                        </tr>
                        <tr style="border-bottom: 1px solid #e0e0e0;">
                            <td style="padding: 15px;">Gujarat</td>
                            <td style="padding: 15px;">3-5 Business Days</td>
                        </tr>
                        <tr>
                            <td style="padding: 15px;">All India</td>
                            <td style="padding: 15px;">5-7 Business Days</td>
                        </tr>
                    </table>
                </div>

                <h2>Shipping Charges</h2>
                <ul style="list-style: none; padding: 0;">
                    <li style="padding: 15px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between;">
                        <span><strong>Free Shipping</strong></span>
                        <span>Orders above ₹2500</span>
                    </li>
                    <li style="padding: 15px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between;">
                        <span><strong>Shipping Charge</strong></span>
                        <span>₹100 for orders below ₹2500</span>
                    </li>
                </ul>

                <h2 style="margin-top: 40px;">Tracking Your Order</h2>
                <p>Once your order is shipped, you will receive a tracking ID via email. You can use this to track your package on the courier's website or in your account.</p>

                <h2>Delivery Areas</h2>
                <p>We deliver across all of India. Some remote areas may take an additional 2-3 days for delivery.</p>

                <h2>Return Shipping</h2>
                <p>Return shipping is free for defective or damaged products. For other returns, standard shipping charges apply.</p>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
