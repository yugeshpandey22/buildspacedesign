<?php
// admin/projects/index.php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - <?php echo SITE_NAME; ?></title>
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
        
        .content-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .top-action { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-primary { background-color: #FDB813; color: #1A2B4C; }
        .btn-primary:hover { background-color: #e0a310; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: #1A2B4C; font-weight: 600; }
        tr:hover { background-color: #fcfcfc; }
        
        .action-links a { margin-right: 10px; color: #1A2B4C; text-decoration: none; }
        .action-links a.edit:hover { color: #4CAF50; }
        .action-links a.delete:hover { color: #f44336; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-active { background-color: #e8f5e9; color: #4CAF50; }
        .badge-inactive { background-color: #fde8e8; color: #c53030; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Built Space Admin</h2>
    <a href="../dashboard.php">Dashboard</a>
    <a href="../services/index.php">Manage Services</a>
    <a href="index.php" class="active">Manage Projects</a>
    <a href="../gallery/index.php">Manage Gallery</a>
<a href="../leads/index.php">View Leads</a>
    <a href="../logout.php" style="margin-top: 50px; color: #ff6b6b;">Logout</a>
</div>

<div class="main-content">
    <div class="header">
        <h1>Manage Projects</h1>
        <a href="../../index.php" target="_blank" style="text-decoration: none; color: #1A2B4C; font-weight: bold;">View Website &rarr;</a>
    </div>

    <div class="content-box">
        <div class="top-action">
            <h3>All Projects</h3>
            <a href="add.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add New Project</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Project Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
                if ($stmt->rowCount() > 0) {
                    while ($row = $stmt->fetch()) {
                        $img_src = !empty($row['image']) ? '../../assets/uploads/'.$row['image'] : '';
                        $status_badge = $row['status'] == 'active' ? 'badge-active' : 'badge-inactive';
                        ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><img src="<?php echo $img_src; ?>" alt="Project" width="60" style="border-radius: 4px; height: 40px; object-fit: cover;"></td>
                            <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['category']); ?></td>
                            <td><span class="badge <?php echo $status_badge; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                            <td class="action-links">
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete" title="Delete" onclick="return confirm('Are you sure you want to delete this project?');"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='6' style='text-align:center;'>No projects found. Click 'Add New Project' to create one.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
