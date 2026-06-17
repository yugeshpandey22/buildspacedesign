<?php
// includes/header.php
require_once 'config.php';
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Swiper CSS & JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <!-- Custom CSS -->
    <?php $style_v = filemtime(__DIR__ . '/../assets/css/style.css'); ?>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo $style_v; ?>">
    
    <!-- Page Specific CSS -->
    <?php
    $page_name = basename($_SERVER['PHP_SELF'], '.php');
    
    // Map pages to their CSS files if they differ
    $css_file = 'assets/css/' . $page_name . '.css';
    if ($page_name == 'projects') $css_file = 'assets/css/project.css';
    if ($page_name == 'services') $css_file = 'assets/css/service.css';
    
    if (file_exists(__DIR__ . '/../' . $css_file)) {
        $page_v = filemtime(__DIR__ . '/../' . $css_file);
        echo '<link rel="stylesheet" href="' . BASE_URL . $css_file . '?v=' . $page_v . '">';
    }
    ?>
</head>
<body>
    <?php include 'navbar.php'; ?>
