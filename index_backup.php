<?php
// index.php
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <img src="<?php echo BASE_URL; ?>assets/images/banner.webp" alt="Banner" class="banner-img">
</section>

<!-- Features / Highlights Section -->
<section class="features">
    <div class="container">
        <div class="features-cards">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fa-solid fa-helmet-safety"></i>
                </div>
                <h3>Expert Engineers</h3>
                <p>Our team consists of highly qualified engineers with decades of experience.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fa-solid fa-building"></i>
                </div>
                <h3>Quality Materials</h3>
                <p>We use only the finest grade materials to ensure the longevity of your building.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h3>On-Time Delivery</h3>
                <p>We pride ourselves on completing projects within the agreed timeline.</p>
            </div>
        </div>
    </div>
</section>

<!-- About Us Preview -->
<section class="section-padding">
    <div class="container about-preview">
        <div class="about-img">
            <img src="<?php echo BASE_URL; ?>assets/images/about_us.png" alt="About Built Space" class="index-about-img">

        </div>
        <div class="about-content">
            <div class="section-title index-section-title-left">
                <span>About Our Company</span>
                <h2>We Are the Leading Construction Company in the Region</h2>
            </div>
            <p>At Built Space, we believe that a building is more than just a structure; it's a legacy. For over 25 years, we have been shaping skylines and building homes that stand the test of time.</p>
            <p>Our commitment to quality, safety, and innovation makes us the preferred choice for clients seeking excellence.</p>
            
            <ul class="about-list">
                <li><i class="fa-solid fa-check"></i> Residential Construction</li>
                <li><i class="fa-solid fa-check"></i> Commercial Buildings</li>
                <li><i class="fa-solid fa-check"></i> Interior Designing & Architecture</li>
            </ul>
            
            <a href="<?php echo BASE_URL; ?>pages/about.php" class="btn btn-primary">Read More About Us</a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title">
            <span>Our Expertise</span>
            <h2>Services We Offer</h2>
        </div>
        
        <div class="services-grid">
            <?php
            require_once 'includes/db.php';
            $stmt_services = $pdo->query("SELECT * FROM services ORDER BY id DESC LIMIT 3");
            if ($stmt_services->rowCount() > 0) {
                while ($row = $stmt_services->fetch()) {
                    $img_src = !empty($row['image']) ? BASE_URL . 'assets/uploads/' . $row['image'] : BASE_URL . 'assets/images/placeholder.jpg';
                    ?>
                    <div class="service-card">
                        <div class="service-img">
                            <?php if(!empty($row['image'])): ?>
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <?php else: ?>
                                <div class="index-service-no-image">No Image</div>
                            <?php endif; ?>
                        </div>
                        <div class="service-content">
                            <div class="service-meta index-service-meta">
                                <?php
                                    $date = isset($row['created_at']) ? date('M d, Y', strtotime($row['created_at'])) : date('M d, Y');
                                ?>
                                <span><i class="fa-regular fa-calendar"></i> <?php echo $date; ?></span>
                                <span><i class="fa-regular fa-user"></i> Admin</span>
                            </div>
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><?php echo substr(strip_tags($row['short_desc']), 0, 100); ?>...</p>
                            <div class="service-footer">
                                <a href="<?php echo BASE_URL; ?>pages/service-detail.php?id=<?php echo $row['id']; ?>" class="service-link">Read More <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align: center; width: 100%; grid-column: 1 / -1;'>No services found.</p>";
            }
            ?>
        </div>
        
        <div class="flex-center index-margin-top">
            <a href="<?php echo BASE_URL; ?>pages/services.php" class="btn btn-secondary">View All Services</a>
        </div>
    </div>
</section>

<!-- Recent Projects Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <span>Our Portfolio</span>
            <h2>Recent Completed Projects</h2>
        </div>
        
        <div class="projects-grid">
            <?php
            $stmt_projects = $pdo->query("SELECT * FROM projects WHERE status='active' ORDER BY id DESC LIMIT 3");
            if ($stmt_projects->rowCount() > 0) {
                while ($row = $stmt_projects->fetch()) {
                    $img_src = !empty($row['image']) ? BASE_URL . 'assets/uploads/' . $row['image'] : BASE_URL . 'assets/images/placeholder.jpg';
                    ?>
                    <div class="project-item">
                        <?php if(!empty($row['image'])): ?>
                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                        <?php else: ?>
                            <div class="index-project-no-image">No Image</div>
                        <?php endif; ?>
                        <div class="project-overlay">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><?php echo htmlspecialchars($row['category']); ?></p>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p style='text-align: center; width: 100%; grid-column: 1 / -1;'>No recent projects found.</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- Featured Showcase Slider Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title">
            <span>Showcase</span>
            <h2>Our Featured Work</h2>
        </div>
        
        <!-- Swiper -->
        <div class="swiper featuredSwiper" style="padding-bottom: 40px;">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <div class="slider-card">
                        <img src="<?php echo BASE_URL; ?>assets/images/slider_modern_residence_1781678289331.png" alt="Modern Residence">
                        <div class="slider-card-content">
                            <h3>Modern Residence</h3>
                            <p>Luxury living with sustainable design</p>
                        </div>
                    </div>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <div class="slider-card">
                        <img src="<?php echo BASE_URL; ?>assets/images/slider_commercial_building_1781678300993.png" alt="Commercial Skyscraper">
                        <div class="slider-card-content">
                            <h3>Commercial Skyscraper</h3>
                            <p>State-of-the-art office spaces</p>
                        </div>
                    </div>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <div class="slider-card">
                        <img src="<?php echo BASE_URL; ?>assets/images/slider_interior_design_1781678314426.png" alt="Interior Design">
                        <div class="slider-card-content">
                            <h3>Interior Design</h3>
                            <p>Premium open-plan living areas</p>
                        </div>
                    </div>
                </div>
                <!-- Slide 4 -->
                <div class="swiper-slide">
                    <div class="slider-card">
                        <img src="<?php echo BASE_URL; ?>assets/images/slider_construction_site_1781678329015.png" alt="Construction Engineering">
                        <div class="slider-card-content">
                            <h3>Construction Engineering</h3>
                            <p>Precision and quality in every build</p>
                        </div>
                    </div>
                </div>
                <!-- Slide 5 -->
                <div class="swiper-slide">
                    <div class="slider-card">
                        <img src="<?php echo BASE_URL; ?>assets/images/slider_sustainable_architecture_1781678343103.png" alt="Sustainable Architecture">
                        <div class="slider-card-content">
                            <h3>Sustainable Architecture</h3>
                            <p>Eco-friendly designs for the future</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Add Pagination -->
            <div class="swiper-pagination"></div>
            <!-- Add Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<!-- Swiper Initialization Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var swiper = new Swiper(".featuredSwiper", {
            slidesPerView: 1,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            breakpoints: {
                640: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 }
            }
        });
    });
</script>

<!-- Call To Action -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to start your next project with us?</h2>
        <p>Get in touch today to receive a free consultation and quote for your construction needs.</p>
        <a href="<?php echo BASE_URL; ?>pages/contact.php" class="btn btn-primary index-contact-btn">Contact Us Now</a>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
