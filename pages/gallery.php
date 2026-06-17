<?php
// pages/gallery.php
require_once '../includes/header.php';
?>

<div class="page-header header-gallery">
    <div class="container" style="position: relative; z-index: 2; text-align: center;">
        <h1 style="color: white; font-size: 48px; margin-bottom: 0; font-weight: 700;">Our Gallery</h1>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="section-title text-center" style="text-align: center;">
            <span>Visuals</span>
            <h2>Life at Built Space</h2>
            <p style="max-width: 750px; margin: 15px auto 0; color: #666; font-size: 16px; line-height: 1.6;">Take a visual tour of our ongoing and completed projects. Our gallery showcases the dedication, precision, and architectural beauty that we bring to every construction site.</p>
        </div>
        
        <div class="projects-grid gallery-grid">
            <?php
            require_once '../includes/db.php';
            $stmt = $pdo->query("SELECT * FROM gallery ORDER BY id DESC");
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch()) {
                    if (!empty($row['image'])) {
                        $img_src = BASE_URL . 'assets/uploads/' . $row['image'];
                        ?>
                        <div class="project-item gallery-item">
                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="gallery-img">
                            <?php if(!empty($row['title'])): ?>
                            <div class="project-overlay gallery-overlay">
                                <h3 class="gallery-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php
                    }
                }
            } else {
                echo "<p class='no-data-msg'>No images found in gallery.</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- Visual Standards Section -->
<section class="visual-standards section-padding" style="background-color: #f9fbfd;">
    <div class="container">
        <div class="standards-wrapper">
            <div class="standards-content">
                <div class="section-title">
                    <span>Our Standards</span>
                    <h2>A Closer Look At Our Craftsmanship</h2>
                </div>
                <p>Every image in our gallery tells a story of hard work, innovation, and unwavering attention to detail. We believe that true quality can be seen in the finest details of our construction.</p>
                
                <div class="standards-features">
                    <div class="s-feature">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <div>
                            <h4>Attention to Detail</h4>
                            <p>From foundational concrete to the final coat of paint, we monitor every inch.</p>
                        </div>
                    </div>
                    <div class="s-feature">
                        <i class="fa-solid fa-camera"></i>
                        <div>
                            <h4>Transparent Process</h4>
                            <p>We document our work to provide total transparency to our clients.</p>
                        </div>
                    </div>
                    <div class="s-feature">
                        <i class="fa-solid fa-palette"></i>
                        <div>
                            <h4>Aesthetic Brilliance</h4>
                            <p>Our designs are not just strong; they are visually stunning masterpieces.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="standards-image">
                <div class="img-collage">
                    <img src="../assets/images/slider_commercial_building_1781678300993.png" alt="Construction detail 1" class="img-1">
                    <img src="../assets/images/about_hero_img.png" alt="Construction detail 2" class="img-2">
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
