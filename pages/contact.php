<?php
// pages/contact.php
require_once '../includes/header.php';
?>

<div class="page-header header-contact">
    <div class="container" style="position: relative; z-index: 2; text-align: center;">
        <h1 style="color: white; font-size: 48px; margin-bottom: 0; font-weight: 700;">Contact Us</h1>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="section-title text-center" style="text-align: center;">
            <span>Let's Connect</span>
            <h2>We Are Here To Help</h2>
            <p style="max-width: 750px; margin: 15px auto 40px; color: #666; font-size: 16px; line-height: 1.6;">Whether you have a question about our services, pricing, or want to start a new project, our team is ready to answer all your questions. Drop us a message below.</p>
        </div>
        
        <div class="about-preview contact-preview">
            <div class="contact-info-section">
                <h2>Get In Touch</h2>
                <p class="contact-desc">We would love to hear from you. Fill out the form or reach out to us directly via phone or email.</p>
                
                <ul class="contact-list contact-details-list">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <div>
                            <strong>Address</strong><br>
                            <span>Bahraich, Lucknow, Uttar Pradesh</span>
                        </div>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <strong>Phone</strong><br>
                            <span><?php echo CONTACT_PHONE; ?></span>
                        </div>
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <strong>Email</strong><br>
                            <span><?php echo CONTACT_EMAIL; ?></span>
                        </div>
                    </li>
                    <li>
                        <i class="fa-solid fa-clock"></i>
                        <div>
                            <strong>Working Hours</strong><br>
                            <span>Mon - Sat: 9AM - 7PM</span>
                        </div>
                    </li>
                    <li>
                        <i class="fa-solid fa-share-nodes"></i>
                        <div>
                            <strong>Follow Us</strong><br>
                            <div class="contact-social">
                                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
            
            <div class="contact-form contact-form-box">
                <h3>Send Us A Message</h3>
                
                <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                    <div style="background-color: #ecfdf5; color: #065f46; padding: 15px 20px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #10b981; font-family: 'Inter', sans-serif; font-size: 15px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-circle-check" style="font-size: 20px;"></i>
                        <div>
                            <strong>Thank you!</strong> Your message has been sent successfully. We will get back to you soon.
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['error'])): ?>
                    <div style="background-color: #fef2f2; color: #991b1b; padding: 15px 20px; border-radius: 8px; margin-bottom: 25px; border-left: 4px solid #ef4444; font-family: 'Inter', sans-serif; font-size: 15px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 20px;"></i>
                        <div>
                            <strong>Error:</strong> 
                            <?php 
                                if($_GET['error'] == 'empty') echo "Please fill all required fields.";
                                elseif($_GET['error'] == 'invalid_email') echo "Please enter a valid email address.";
                                elseif($_GET['error'] == 'invalid_phone') echo "Please enter a valid 10-digit phone number.";
                                else echo "Something went wrong. Please try again.";
                            ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?php echo BASE_URL; ?>ajax/contact-submit.php" method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required minlength="3">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number" required placeholder="10-digit mobile number">
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary contact-submit-btn">Submit Inquiry</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section section-padding" style="background-color: #f9fbfd;">
    <div class="container">
        <div class="section-title text-center" style="text-align: center;">
            <span>Our Location</span>
            <h2>Visit Our Headquarters</h2>
            <p style="max-width: 700px; margin: 15px auto 40px; color: #666; font-size: 16px; line-height: 1.6;">We welcome you to visit our office for a face-to-face consultation. Let's discuss how we can turn your construction dreams into reality over a cup of coffee.</p>
        </div>
        <div class="map-container" style="border-radius: 12px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.1); width: 100%; max-width: 100%; display: block;">
            <iframe src="https://www.google.com/maps?q=Bahraich,+Uttar+Pradesh&output=embed" width="100%" height="450" style="border:0; display: block; width: 100%;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
