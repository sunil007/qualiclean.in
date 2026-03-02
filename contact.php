<?php
$page_title = "Contact Us - Qualiclean";
include 'includes/header.php';
?>

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a> / <span>Contact Us</span>
        </div>
    </div>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <h1>Contact Us</h1>
            <p class="section-subtitle">Have questions? Get in touch with our team</p>

            <div class="contact-wrapper">
                <div class="contact-info">
                    <div class="info-card">
                        <i class="fas fa-phone"></i>
                        <h3>Phone</h3>
                        <p><a href="tel:+919099844844">+91-9099844844</a></p>
                        <p><a href="tel:+917574844844">+91-7574844844</a></p>
                    </div>

                    <div class="info-card">
                        <i class="fas fa-envelope"></i>
                        <h3>Email</h3>
                        <p><a href="mailto:hello@justnuts.co">hello@justnuts.co</a></p>
                        <p><a href="mailto:hello@somaniagroimpex.com">hello@somaniagroimpex.com</a></p>
                    </div>

                    <div class="info-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Address - Prahlad Nagar</h3>
                        <p>31, Rivera Arcade<br>100 Feet Anand Nagar Road<br>Opp. Starbucks, Prahlad Nagar<br>Ahmedabad – 380015</p>
                    </div>

                    <div class="info-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>Address - Thaltej</h3>
                        <p>5, Earth Essence<br>Zydus Hospital Road<br>Nr. Hebatpur Cross Road Thaltej<br>Ahmedabad – 380059</p>
                    </div>
                </div>

                <div class="contact-form">
                    <h2>Send us a Message</h2>
                    <form method="POST" action="#" class="form">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

<?php include 'includes/footer.php'; ?>
