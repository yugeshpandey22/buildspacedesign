<?php
// index.php
require_once 'includes/header.php';
?>

<!-- Interactive Hero Section -->
<style>
.interactive-hero { position: relative; width: 100%; height: 100vh; overflow: hidden; background-color: #0a0a0a; margin-top: -80px; /* pull up behind header */ padding-top: 80px; }
#hero-canvas { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0; }
.hero-content-wrapper { position: relative; z-index: 10; width: 100%; height: 100%; display: flex; flex-direction: column; pointer-events: none; }
.hero-main { flex: 1; display: flex; align-items: center; justify-content: center; text-align: center; padding: 0 20px; }
.hero-text-container { max-width: 800px; pointer-events: auto; }
.hero-title { font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 800; color: #ffffff; letter-spacing: -0.02em; margin-bottom: 20px; font-family: 'Inter', sans-serif; line-height: 1.2; text-transform: capitalize; }
.hero-description { font-size: 1.125rem; color: #a3a3a3; margin-bottom: 40px; max-width: 800px; margin-left: auto; margin-right: auto; line-height: 1.6; font-weight: 400; }
.hero-buttons { display: flex; align-items: center; justify-content: center; gap: 16px; margin-top: 30px; }
.btn-hero { padding: 14px 32px; border-radius: 12px; font-weight: 600; font-size: 1.1rem; text-decoration: none; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; }
.btn-explore { background-color: #d4a331; color: #111827; border-bottom: 4px solid #a67c22; }
.btn-explore:hover { background-color: #e5b33d; transform: translateY(2px); border-bottom-width: 2px; margin-bottom: 2px; }
.btn-quote { background-color: #171717; color: #ffffff; border: 1px solid #d4a331; }
.btn-quote:hover { background-color: #262626; }
@media (max-width: 640px) { .hero-buttons { flex-direction: column; width: 100%; max-width: 300px; margin: 30px auto 0; } .btn-hero { width: 100%; } }
</style>

<section class="interactive-hero">
    <canvas id="hero-canvas"></canvas>
    
    <div class="hero-content-wrapper">
        <main class="hero-main">
            <div class="hero-text-container">
                <h1 class="hero-title">Construction Developer & Pile Foundation Experts</h1>
                <p class="hero-description"><strong>Strong Work. Trusted Quality.</strong><br>We deliver exceptional construction services with innovative solutions, quality craftsmanship, and unwavering commitment to excellence. From residential to commercial projects.</p>
                <div class="hero-buttons">
                    <a href="<?php echo BASE_URL; ?>pages/services.php" class="btn-hero btn-explore">Explore Services</a>
                    <a href="<?php echo BASE_URL; ?>pages/contact.php" class="btn-hero btn-quote">Get Free Quote</a>
                </div>
            </div>
        </main>
    </div>
</section>

<!-- Three.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById('hero-canvas');
    if (!canvas) return;

    const scene = new THREE.Scene();
    // Dark theme background
    scene.background = new THREE.Color('#0a0a0a');
    
    const camera = new THREE.PerspectiveCamera(50, window.innerWidth / window.innerHeight, 0.1, 100);
    camera.position.z = 20;

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.outputEncoding = THREE.sRGBEncoding;

    // Lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 1.2);
    scene.add(ambientLight);
    
    const dirLight = new THREE.DirectionalLight(0xffffff, 1.5);
    dirLight.position.set(5, 10, 5);
    scene.add(dirLight);

    // Instanced Spheres (Ballpit logic alternative)
    const sphereCount = 80;
    const geometry = new THREE.SphereGeometry(1, 32, 32);
    const material = new THREE.MeshPhysicalMaterial({ 
        metalness: 0.8, 
        roughness: 0.3, 
        clearcoat: 1.0, 
        clearcoatRoughness: 0.2
    });

    const instancedMesh = new THREE.InstancedMesh(geometry, material, sphereCount);
    const dummy = new THREE.Object3D();
    const colors = ["#444444", "#222222", "#111111"];
    const colorObj = new THREE.Color();
    
    // Physics arrays
    const positions = [];
    const velocities = [];
    const sizes = [];

    for (let i = 0; i < sphereCount; i++) {
        // Random positions inside a bounding box
        positions.push(new THREE.Vector3(
            (Math.random() - 0.5) * 20,
            (Math.random() - 0.5) * 20,
            (Math.random() - 0.5) * 10
        ));
        
        // Random velocities
        velocities.push(new THREE.Vector3(
            (Math.random() - 0.5) * 0.05,
            (Math.random() - 0.5) * 0.05,
            (Math.random() - 0.5) * 0.05
        ));

        // Random sizes
        const size = Math.random() * 0.5 + 0.3;
        sizes.push(size);

        // Assign colors
        colorObj.set(colors[i % colors.length]);
        instancedMesh.setColorAt(i, colorObj);
    }

    instancedMesh.instanceMatrix.setUsage(THREE.DynamicDrawUsage);
    scene.add(instancedMesh);

    // Mouse Interaction
    const mouse = new THREE.Vector2();
    let isMouseMoving = false;
    
    window.addEventListener('mousemove', (e) => {
        mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
        mouse.y = -(e.clientY / window.innerHeight) * 2 + 1;
        isMouseMoving = true;
    });

    const raycaster = new THREE.Raycaster();
    const plane = new THREE.Plane(new THREE.Vector3(0, 0, 1), 0);
    const intersectPoint = new THREE.Vector3();

    // Resize
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

    // Animation Loop
    function animate() {
        requestAnimationFrame(animate);

        // Mouse interaction logic (attract/repel spheres lightly)
        if (isMouseMoving) {
            raycaster.setFromCamera(mouse, camera);
            raycaster.ray.intersectPlane(plane, intersectPoint);
        }

        for (let i = 0; i < sphereCount; i++) {
            const pos = positions[i];
            const vel = velocities[i];
            const size = sizes[i];

            // Add simple gravity/floating effect
            pos.add(vel);

            // Bouncing off invisible walls
            const boundX = 12; const boundY = 10; const boundZ = 5;
            if (Math.abs(pos.x) > boundX) { pos.x = Math.sign(pos.x) * boundX; vel.x *= -1; }
            if (Math.abs(pos.y) > boundY) { pos.y = Math.sign(pos.y) * boundY; vel.y *= -1; }
            if (Math.abs(pos.z) > boundZ) { pos.z = Math.sign(pos.z) * boundZ; vel.z *= -1; }

            // Mouse repulsion
            if (isMouseMoving) {
                const dist = pos.distanceTo(intersectPoint);
                if (dist < 4) {
                    const repel = new THREE.Vector3().subVectors(pos, intersectPoint).normalize().multiplyScalar(0.02);
                    vel.add(repel);
                }
            }
            
            // Limit velocity
            vel.clampLength(0, 0.05);

            // Update instance
            dummy.position.copy(pos);
            dummy.scale.set(size, size, size);
            dummy.updateMatrix();
            instancedMesh.setMatrixAt(i, dummy.matrix);
        }

        instancedMesh.instanceMatrix.needsUpdate = true;
        renderer.render(scene, camera);
    }

    animate();
});
</script>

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
