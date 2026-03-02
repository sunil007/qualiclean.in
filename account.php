<?php
$page_title = "My Account - Qualiclean";
include 'includes/header.php';
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / <span>My Account</span>
        </div>
    </div>

    <!-- Account Section -->
    <section style="padding: 60px 0;">
        <div class="container">
            <h1>My Account</h1>

            <div style="display: grid; grid-template-columns: 250px 1fr; gap: 30px; margin-top: 40px;">
                <!-- Sidebar -->
                <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; height: fit-content;">
                    <ul style="list-style: none;">
                        <li><a href="#" style="display: block; padding: 12px 0; border-bottom: 1px solid #e0e0e0; color: #333;">Profile</a></li>
                        <li><a href="#" style="display: block; padding: 12px 0; border-bottom: 1px solid #e0e0e0; color: #333;">Order History</a></li>
                        <li><a href="#" style="display: block; padding: 12px 0; border-bottom: 1px solid #e0e0e0; color: #333;">Wishlist</a></li>
                        <li><a href="#" style="display: block; padding: 12px 0; border-bottom: 1px solid #e0e0e0; color: #333;">Addresses</a></li>
                        <li><a href="#" style="display: block; padding: 12px 0; color: #333;">Settings</a></li>
                    </ul>
                </div>

                <!-- Main Content -->
                <div>
                    <h2>Welcome Back!</h2>
                    <p style="color: #666; margin-bottom: 30px;">Please log in to access your account details and view your orders.</p>

                    <!-- Login Form -->
                    <div style="background-color: #f9f9f9; padding: 30px; border-radius: 8px; max-width: 400px;">
                        <h3>Sign In</h3>
                        <form method="POST" class="form">
                            <div class="form-group">
                                <label for="login-email">Email Address</label>
                                <input type="email" id="login-email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="login-password">Password</label>
                                <input type="password" id="login-password" name="password" required>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                <label style="display: flex; align-items: center;">
                                    <input type="checkbox" name="remember">
                                    <span style="margin-left: 8px; font-size: 0.9rem;">Remember me</span>
                                </label>
                                <a href="#" style="font-size: 0.9rem;">Forgot password?</a>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                        </form>
                        <p style="margin-top: 20px; text-align: center;">Don't have an account? <a href="#" style="color: #8B4513; font-weight: 600;">Create one</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
