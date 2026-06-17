<?php
// admin/gallery/delete.php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    
    if ($item && !empty($item['image'])) {
        $file_path = '../../assets/uploads/' . $item['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    $delete = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
    $delete->execute([$id]);
}

header("Location: index.php");
exit();
?>
