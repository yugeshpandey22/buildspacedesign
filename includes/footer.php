<?php
// includes/footer.php
?>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-col brand-col">
                <a href="<?php echo BASE_URL; ?>" class="brand-logo footer-logo">
                    <img src="<?php echo BASE_URL; ?>assets/images/logo.jpg" alt="Built Space Logo" class="logo-img">
                </a>
                <p>We are a premium construction company dedicated to building your dreams into reality with the highest standards of quality and safety.</p>
                <div class="social-links footer-socials">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-col links-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/about.php">About Us</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/services.php">Our Services</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/projects.php">Recent Projects</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/contact.php">Contact Us</a></li>
                </ul>
            </div>
            
            <div class="footer-col services-col">
                <h3>Our Services</h3>
                <ul>
                    <li><a href="#">Building Construction</a></li>
                    <li><a href="#">Architecture Design</a></li>
                    <li><a href="#">Interior Design</a></li>
                    <li><a href="#">Renovation</a></li>
                    <li><a href="#">Consulting</a></li>
                </ul>
            </div>
            
            <div class="footer-col contact-col">
                <h3>Contact Info</h3>
                <ul class="contact-list">
                    <li><i class="fa-solid fa-location-dot"></i> <span>Bahraich, Lucknow, Uttar Pradesh</span></li>
                    <li><i class="fa-solid fa-phone"></i> <span><?php echo CONTACT_PHONE; ?></span></li>
                    <li><i class="fa-solid fa-envelope"></i> <span><?php echo CONTACT_EMAIL; ?></span></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="container flex-space-between">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                <p>Designed by mineib <i class="fa-solid fa-heart" style="color: red;"></i></p>
            </div>
        </div>
    </footer>
    
    <!-- Custom JS -->
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>
