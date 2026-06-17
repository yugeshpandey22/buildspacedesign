<?php
// includes/navbar.php
?>
<header class="site-header">
    <div class="top-bar">
        <div class="container flex-space-between">
            <div class="contact-info">
                <span><i class="fa-solid fa-envelope"></i> <?php echo CONTACT_EMAIL; ?></span>
                <span><i class="fa-solid fa-phone"></i> <?php echo CONTACT_PHONE; ?></span>
            </div>
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
    <nav class="navbar container flex-space-between">
        <a href="<?php echo BASE_URL; ?>" class="brand-logo">
            <img src="<?php echo BASE_URL; ?>assets/images/logo.jpg" alt="Built Space Logo" class="logo-img">
        </a>
        
        <div class="nav-links">
            <ul class="nav-menu">
                <li><a href="<?php echo BASE_URL; ?>index.php" class="nav-item">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/about.php" class="nav-item">About Us</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/services.php" class="nav-item">Services</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/projects.php" class="nav-item">Projects</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/gallery.php" class="nav-item">Gallery</a></li>
                <li><a href="<?php echo BASE_URL; ?>pages/contact.php" class="nav-item">Contact</a></li>
            </ul>
            <div class="nav-cta-mobile">
                <a href="<?php echo BASE_URL; ?>pages/contact.php" class="btn btn-primary" style="display: block; width: 100%; text-align: center;">Get a Quote</a>
            </div>
        </div>
        
        <div class="nav-cta">
            <a href="<?php echo BASE_URL; ?>pages/contact.php" class="btn btn-primary">Get a Quote</a>
        </div>
        
        <div class="mobile-menu-btn">
            <i class="fa-solid fa-bars"></i>
        </div>
    </nav>
</header>
