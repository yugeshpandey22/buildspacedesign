<?php
// admin/dashboard.php
session_start();
require_once '../includes/config.php';

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 250px; background-color: #1A2B4C; color: white; min-height: 100vh; padding: 20px; }
        .sidebar a { display: block; color: #a0aabf; text-decoration: none; padding: 10px 0; margin-bottom: 5px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar a:hover { color: #FDB813; }
        .main-content { flex: 1; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); text-align: center; }
        .card h3 { margin-bottom: 10px; color: #1A2B4C; }
        .card .number { font-size: 32px; font-weight: bold; color: #FDB813; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Built Space Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="services/index.php">Manage Services</a>
    <a href="projects/index.php">Manage Projects</a>
    <a href="gallery/index.php">Manage Gallery</a>
<a href="leads/index.php">View Leads</a>
    <a href="logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="main-content">
    <div class="header">
        <h1>Welcome, <?php echo $_SESSION['admin_username']; ?>!</h1>
        <a href="../index.php" target="_blank" style="text-decoration: none; color: #1A2B4C; font-weight: bold;">View Website &rarr;</a>
    </div>

<?php
    require_once '../includes/db.php';
    
    // Fetch counts
    $projects_count = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    $services_count = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
    $leads_count = $pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn();
?>
    <div class="cards">
        <div class="card">
            <h3>Total Projects</h3>
            <div class="number"><?php echo $projects_count; ?></div>
        </div>
        <div class="card">
            <h3>Total Services</h3>
            <div class="number"><?php echo $services_count; ?></div>
        </div>
        <div class="card">
            <h3>New Leads</h3>
            <div class="number"><?php echo $leads_count; ?></div>
        </div>
    </div>
</div>

</body>
</html>
