<?php
// pages/service-detail.php
require_once '../includes/header.php';
require_once '../includes/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<div class='container section-padding'><h2>Service not found.</h2><a href='services.php' class='btn btn-primary'>Back to Services</a></div>";
    require_once '../includes/footer.php';
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    echo "<div class='container section-padding'><h2>Service not found.</h2><a href='services.php' class='btn btn-primary'>Back to Services</a></div>";
    require_once '../includes/footer.php';
    exit();
}

$img_src = !empty($service['image']) ? BASE_URL . 'assets/uploads/' . $service['image'] : BASE_URL . 'assets/images/services_banner.png';
$title = htmlspecialchars($service['title']);
?>

<!-- Premium Hero Section -->
<div class="service-hero" style="background-image: url('<?php echo $img_src; ?>');">
    <div class="service-hero-overlay"></div>
    <div class="container service-hero-content">
        <h1><?php echo $title; ?></h1>
    </div>
</div>

<section class="section-padding bg-light service-page-wrapper">
    <div class="service-container">
        
        <!-- Main Content Area -->
        <div class="service-main-content">
            <div class="service-img-featured">
                <img src="<?php echo $img_src; ?>" alt="<?php echo $title; ?>">
            </div>
            
            <div class="service-detail-text">
                <h2>Overview</h2>
                <?php 
                    $content = !empty($service['long_desc']) ? $service['long_desc'] : $service['short_desc'];
                    // Decode in case it was encoded
                    $content = htmlspecialchars_decode($content);
                    
                    if (strip_tags($content) == $content) {
                        // The text has no HTML. Let's format it.
                        // Add breaks before known headings
                        $headings = [
                            'Building Construction',
                            'Architectural Design',
                            'Interior Design',
                            'Turnkey Projects',
                            'Renovation &amp; Remodeling',
                            'Renovation & Remodeling',
                            'Project Management',
                            'Structural Design &amp; Engineering',
                            'Structural Design & Engineering',
                            'Commercial Construction'
                        ];
                        
                        foreach ($headings as $heading) {
                            // Replace heading with h3
                            $content = str_replace($heading, "\n\n<h3>$heading</h3>\n", $content);
                        }
                        
                        // Using white-space: pre-line in CSS to handle newlines elegantly
                        $formatted_content = nl2br(htmlspecialchars($content, ENT_NOQUOTES));
                        // Re-decode h3 tags that we just added (since htmlspecialchars encoded them)
                        $formatted_content = str_replace('&lt;h3&gt;', '<h3 style="color:var(--srv-primary); margin-top:25px; margin-bottom:10px;">', $formatted_content);
                        $formatted_content = str_replace('&lt;/h3&gt;', '</h3>', $formatted_content);
                        
                        echo "<div class='plain-text-content' style='white-space: normal;'>{$formatted_content}</div>";
                    } else {
                        echo $content;
                    }
                ?>
            </div>
            
            <div class="service-benefits">
                <h3>Why Choose This Service?</h3>
                <ul>
                    <li><i class="fa-solid fa-check"></i> High-quality materials and execution</li>
                    <li><i class="fa-solid fa-check"></i> Experienced team of engineers</li>
                    <li><i class="fa-solid fa-check"></i> On-time project delivery</li>
                    <li><i class="fa-solid fa-check"></i> 100% satisfaction guarantee</li>
                </ul>
            </div>
        </div>

        <!-- Sidebar Area -->
        <div class="service-sidebar">
            
            <!-- Other Services Widget -->
            <div class="sidebar-widget">
                <h3 class="widget-title">Other Services</h3>
                <ul class="other-services-list">
                    <?php
                    $other_stmt = $pdo->prepare("SELECT id, title FROM services WHERE id != ? ORDER BY id DESC LIMIT 5");
                    $other_stmt->execute([$id]);
                    while($other = $other_stmt->fetch()):
                    ?>
                    <li>
                        <a href="service-detail.php?id=<?php echo $other['id']; ?>">
                            <?php echo htmlspecialchars((strlen($other['title']) > 35) ? substr($other['title'], 0, 35) . '...' : $other['title']); ?>
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </div>

            <!-- Download Brochure Widget -->
            <div class="sidebar-widget download-widget">
                <h3 class="widget-title">Company Brochure</h3>
                <p>Download our brochure to see our complete portfolio and service offerings.</p>
                <a href="#" class="btn-download">
                    <i class="fa-solid fa-file-pdf"></i> Download PDF
                </a>
            </div>

            <!-- CTA Banner Widget -->
            <div class="sidebar-widget cta-widget">
                <h3>Ready to Start Your Project?</h3>
                <p>Contact our experts today for a free consultation and personalized quote.</p>
                <a href="contact.php" class="btn btn-primary cta-widget-btn">Get a Quote</a>
            </div>

        </div>
    </div>
</section>

<?php
require_once '../includes/footer.php';
?>
