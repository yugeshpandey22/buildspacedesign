<?php
// admin/services/edit.php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

// Fetch existing service
$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
$stmt->execute([$id]);
$service = $stmt->fetch();

if (!$service) {
    die("Service not found!");
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = htmlspecialchars($_POST['title']);
    $short_desc = htmlspecialchars($_POST['short_desc']);
    $long_desc = htmlspecialchars($_POST['long_desc']);
    $status = $_POST['status'];

    $image_name = $service['image']; // keep existing image by default
    
    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($file_ext, $allowed)) {
            $new_filename = uniqid('service_') . '.' . $file_ext;
            $upload_path = '../../assets/uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image_name = $new_filename;
                // Optionally delete old image here
            } else {
                $error = "Failed to upload new image.";
            }
        } else {
            $error = "Invalid image format.";
        }
    }

    if (empty($error)) {
        $update = $pdo->prepare("UPDATE services SET title=?, short_desc=?, long_desc=?, image=?, status=? WHERE id=?");
        if ($update->execute([$title, $short_desc, $long_desc, $image_name, $status, $id])) {
            $success = "Service updated successfully!";
            // Update local variable to show new data in form
            $service['title'] = $title;
            $service['short_desc'] = $short_desc;
            $service['long_desc'] = $long_desc;
            $service['image'] = $image_name;
            $service['status'] = $status;
        } else {
            $error = "Failed to update database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; margin: 0; background-color: #f4f6f9; display: flex; }
        .sidebar { width: 250px; background-color: #1A2B4C; color: white; min-height: 100vh; padding: 20px; }
        .sidebar h2 { font-size: 20px; margin-bottom: 30px; }
        .sidebar a { display: block; color: #a0aabf; text-decoration: none; padding: 10px 0; margin-bottom: 5px; border-bottom: 1px solid rgba(255,255,255,0.1); transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { color: #FDB813; }
        
        .main-content { flex: 1; padding: 30px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .header h1 { margin: 0; font-size: 24px; color: #1A2B4C; }
        
        .content-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; }
        .form-group input[type="text"], .form-group select, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-primary { background-color: #FDB813; color: #1A2B4C; }
        .btn-primary:hover { background-color: #e0a310; }
        .btn-secondary { background-color: #eee; color: #333; margin-left: 10px; }
        
        .alert { padding: 15px; border-radius: 4px; margin-bottom: 20px; }
        .alert-error { background-color: #fde8e8; color: #c53030; border: 1px solid #f8b4b4; }
        .alert-success { background-color: #def7ec; color: #03543f; border: 1px solid #84e1bc; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Built Space Admin</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="index.php" class="active">Manage Services</a>
    <a href="../projects/index.php">Manage Projects</a>
    <a href="../gallery/index.php">Manage Gallery</a>
<a href="../leads/index.php">View Leads</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="main-content">
    <div class="header">
        <h1>Edit Service</h1>
        <a href="index.php" class="btn btn-secondary">&larr; Back to Services</a>
    </div>

    <div class="content-box">
        <?php if($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
        <?php if($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Service Title</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($service['title']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Short Description</label>
                <textarea name="short_desc" rows="3" required><?php echo htmlspecialchars($service['short_desc']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Long Description</label>
                <textarea name="long_desc" rows="6"><?php echo htmlspecialchars($service['long_desc']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Current Image</label>
                <?php if($service['image']): ?>
                    <img src="../../assets/uploads/<?php echo $service['image']; ?>" width="100" style="display:block; margin-bottom:10px; border-radius:4px;">
                <?php else: ?>
                    <p>No image uploaded.</p>
                <?php endif; ?>
                <label>Upload New Image (Leaves current if empty)</label>
                <input type="file" name="image" accept="image/*">
            </div>
            
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="active" <?php echo $service['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $service['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">Update Service</button>
        </form>
    </div>
</div>

</body>
</html>
