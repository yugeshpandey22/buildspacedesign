<?php
// pages/about.php
require_once '../includes/header.php';
?>



<div class="page-header header-about">
    <div class="container" style="position: relative; z-index: 2; text-align: center;">
        <h1 style="color: white; font-size: 48px; margin-bottom: 0; font-weight: 700;">About Us</h1>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="about-hero">
            <div class="about-hero-img">
                <!-- High quality professional construction image -->
                <img src="https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=800&q=80" alt="Construction Professionals">
                <div class="about-experience-badge">
                    <h3>25+</h3>
                    <span>Years Of<br>Experience</span>
                </div>
            </div>
            
            <div class="about-hero-text">
                <h4>Welcome to Built Space</h4>
                <h2>We Are The Best Construction Company</h2>
                <p>At Built Space, our journey began over 25 years ago with a simple mission: to deliver unparalleled construction services while maintaining the highest standards of safety, quality, and integrity. We specialize in residential, commercial, and industrial construction, turning architectural visions into concrete reality.</p>
                <p>Our team consists of highly skilled engineers, architects, and builders who are passionate about creating sustainable and modern infrastructures. From ground-breaking to the final coat of paint, we ensure excellence in every detail.</p>
                
                <ul>
                    <li><i class="fa-solid fa-check-circle"></i> Quality Materials</li>
                    <li><i class="fa-solid fa-check-circle"></i> Professional Team</li>
                    <li><i class="fa-solid fa-check-circle"></i> Timely Handover</li>
                    <li><i class="fa-solid fa-check-circle"></i> Modern Technology</li>
                    <li><i class="fa-solid fa-check-circle"></i> 100% Satisfaction</li>
                    <li><i class="fa-solid fa-check-circle"></i> Affordable Pricing</li>
                </ul>
                
                <a href="contact.php" class="btn btn-primary" style="margin-top: 30px;">Contact Us Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="mission-vision-section section-padding" style="background-color: #f4f6f9;">
    <div class="container">
        <div class="mv-grid">
            <div class="mv-box">
                <div class="mv-icon">
                    <i class="fa-solid fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>To deliver high-quality, cost-effective construction projects on schedule by employing and supporting motivated, flexible, and focused teams. We value the importance of our relationships and will continue to remain fair and true in our dealings with all employees, clients, vendors, and partners.</p>
            </div>
            <div class="mv-box">
                <div class="mv-icon">
                    <i class="fa-solid fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>To be the premier construction company by achieving extraordinary results for our customers, building satisfying careers for our people, and earning a fair return on the value we deliver. We strive to shape the future of modern architecture through sustainable and innovative building practices.</p>
            </div>
        </div>
    </div>
</section>

<section class="values-section">
    <div class="container">
        <div class="section-title text-center">
            <span>Our Core Values</span>
            <h2>Why Choose Built Space?</h2>
        </div>
        
        <div class="values-grid">
            <div class="value-box">
                <div class="value-icon">
                    <i class="fa-solid fa-gem"></i>
                </div>
                <h4>Unmatched Quality</h4>
                <p>We never compromise on the quality of our materials and workmanship. Every project is built to stand the test of time.</p>
            </div>
            <div class="value-box">
                <div class="value-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h4>On-Time Delivery</h4>
                <p>We understand the value of your time. Our efficient planning ensures that your project is completed exactly as scheduled.</p>
            </div>
            <div class="value-box">
                <div class="value-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h4>Expert Professionals</h4>
                <p>Our dedicated team of architects, engineers, and workers bring decades of experience to every site they manage.</p>
            </div>
        </div>
    </div>
</section>

<section class="process-section section-padding">
    <div class="container">
        <div class="section-title text-center">
            <span>How We Work</span>
            <h2>Our Construction Process</h2>
        </div>
        
        <div class="process-grid">
            <div class="process-box">
                <div class="process-step">01</div>
                <h4>Consultation & Planning</h4>
                <p>We begin by understanding your vision, budget, and requirements. Detailed planning ensures a solid foundation for your project.</p>
            </div>
            <div class="process-box">
                <div class="process-step">02</div>
                <h4>Design & Architecture</h4>
                <p>Our expert architects create innovative and sustainable blueprints, bringing your concepts to life through 3D models.</p>
            </div>
            <div class="process-box">
                <div class="process-step">03</div>
                <h4>Construction & Build</h4>
                <p>With high-quality materials and expert engineering, our team executes the construction safely and efficiently.</p>
            </div>
            <div class="process-box">
                <div class="process-step">04</div>
                <h4>Final Handover</h4>
                <p>We conduct rigorous quality checks before delivering the keys. Your satisfaction is our ultimate goal.</p>
            </div>
        </div>
    </div>
</section>

<section class="stats-banner">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <h2>150+</h2>
                <p>Expert Workers</p>
            </div>
            <div class="stat-item">
                <h2>500+</h2>
                <p>Completed Projects</p>
            </div>
            <div class="stat-item">
                <h2>100%</h2>
                <p>Happy Clients</p>
            </div>
            <div class="stat-item">
                <h2>25+</h2>
                <p>Awards Won</p>
            </div>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
