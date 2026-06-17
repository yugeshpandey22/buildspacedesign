<?php
// pages/projects.php
require_once '../includes/header.php';
?>

<div class="page-header header-projects">
    <div class="container" style="position: relative; z-index: 2; text-align: center;">
        <h1 style="color: white; font-size: 48px; margin-bottom: 0; font-weight: 700;">Our Projects</h1>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="section-title" style="text-align: center;">
            <span>Our Work</span>
            <h2>Explore Our Latest Projects</h2>
            <p style="max-width: 750px; margin: 15px auto 0; color: #666; font-size: 16px; line-height: 1.6;">Browse through our extensive portfolio of successful construction and architectural projects. From residential complexes to commercial high-rises, our work speaks volumes about our commitment to quality, durability, and innovation.</p>
        </div>
        
        <div class="projects-grid">
            <?php
            require_once '../includes/db.php';
            $stmt = $pdo->query("SELECT * FROM projects WHERE status='active' ORDER BY id DESC");
            if ($stmt->rowCount() > 0) {
                while ($row = $stmt->fetch()) {
                    $img_src = !empty($row['image']) ? BASE_URL . 'assets/uploads/' . $row['image'] : BASE_URL . 'assets/images/placeholder.jpg';
                    ?>
                    <div class="project-item">
                        <?php if(!empty($row['image'])): ?>
                            <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                        <?php else: ?>
                            <div class="project-no-image">No Image</div>
                        <?php endif; ?>
                        <div class="project-overlay">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <p><?php echo htmlspecialchars($row['category']); ?></p>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p class='no-data-msg'>No projects found.</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- Project Excellence Section -->
<section class="project-excellence section-padding" style="background-color: #f9fbfd;">
    <div class="container">
        <div class="section-title text-center" style="text-align: center;">
            <span>Our Guarantee</span>
            <h2>Why Our Projects Stand Out</h2>
        </div>
        
        <div class="excellence-grid">
            <div class="excellence-card">
                <div class="exc-icon"><i class="fa-solid fa-trophy"></i></div>
                <h4>Award-Winning Designs</h4>
                <p>Our architectural marvels have been recognized globally for their aesthetic appeal and structural innovation.</p>
            </div>
            <div class="excellence-card">
                <div class="exc-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h4>Safety First</h4>
                <p>We maintain strict safety protocols on every site to ensure zero accidents and secure working conditions.</p>
            </div>
            <div class="excellence-card">
                <div class="exc-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                <h4>On-Time Completion</h4>
                <p>We value your time and investment, ensuring every phase of the project is completed exactly on schedule.</p>
            </div>
            <div class="excellence-card">
                <div class="exc-icon"><i class="fa-solid fa-gem"></i></div>
                <h4>Premium Materials</h4>
                <p>We source only the highest grade materials to ensure your property remains durable and beautiful for generations.</p>
            </div>
        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
