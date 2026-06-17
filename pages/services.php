<?php
// pages/services.php
require_once '../includes/header.php';
?>

<div class="page-header header-services">
    <div class="container" style="position: relative; z-index: 2; text-align: center;">
        <h1 style="color: white; font-size: 48px; margin-bottom: 0; font-weight: 700;">Our Services</h1>
    </div>
</div>

<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title" style="text-align: center;">
            <span>What We Do</span>
            <h2>We Offer The Best Services</h2>
            <p style="max-width: 750px; margin: 15px auto 0; color: #666; font-size: 16px; line-height: 1.6;">We specialize in delivering high-end construction, architectural, and design services that meet the dynamic needs of our clients. Our commitment to excellence ensures that every project is built with precision, durability, and a touch of modern innovation.</p>
        </div>
        
        <div class="services-grid">
            <?php
            require_once '../includes/db.php';
            $stmt = $pdo->query("SELECT * FROM services ORDER BY id DESC");
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch()) {
                    $img_src = !empty($row['image']) ? BASE_URL . 'assets/uploads/' . $row['image'] : BASE_URL . 'assets/images/placeholder.jpg';
                    ?>
                    <div class="service-card">
                        <div class="service-img">
                            <?php if(!empty($row['image'])): ?>
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <?php else: ?>
                                <div class="service-no-image">No Image</div>
                            <?php endif; ?>
                        </div>
                        <div class="service-content">
                            <div class="service-meta">
                                <?php
                                    $date = isset($row['created_at']) ? date('M d, Y', strtotime($row['created_at'])) : date('M d, Y');
                                ?>
                                <span><i class="fa-regular fa-calendar"></i> <?php echo $date; ?></span>
                                <span><i class="fa-regular fa-user"></i> Admin</span>
                            </div>
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><?php echo substr(strip_tags($row['short_desc']), 0, 100); ?>...</p>
                            <div class="service-footer">
                                <a href="service-detail.php?id=<?php echo $row['id']; ?>" class="service-link">Read More <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p class='no-data-msg'>No services found.</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- Our Approach Section -->
<section class="service-approach section-padding">
    <div class="container">
        <div class="approach-wrapper">
            <div class="approach-text">
                <div class="section-title">
                    <span>Our Methodology</span>
                    <h2>A Professional Approach to Every Project</h2>
                </div>
                <p>At Built Space, we don't just build structures; we create lasting value. Our professional methodology combines cutting-edge technology with decades of engineering expertise to deliver projects that exceed expectations.</p>
                <ul class="approach-list">
                    <li>
                        <div class="approach-icon"><i class="fa-solid fa-microchip"></i></div>
                        <div class="approach-info">
                            <h4>Advanced Technology</h4>
                            <p>We utilize the latest construction technologies and software for precise planning and flawless execution.</p>
                        </div>
                    </li>
                    <li>
                        <div class="approach-icon"><i class="fa-solid fa-hard-hat"></i></div>
                        <div class="approach-info">
                            <h4>Expert Engineering</h4>
                            <p>Our team of highly qualified engineers ensures structural integrity and strict adherence to safety standards.</p>
                        </div>
                    </li>
                    <li>
                        <div class="approach-icon"><i class="fa-solid fa-leaf"></i></div>
                        <div class="approach-info">
                            <h4>Sustainable Building</h4>
                            <p>We incorporate eco-friendly materials and energy-efficient designs to create sustainable modern spaces.</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="approach-image">
                <img src="../assets/images/about_hero_img.png" alt="Professional Construction">
                <div class="approach-overlay">
                    <h3>100% Quality Assurance</h3>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
