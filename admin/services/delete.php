<?php
// admin/services/delete.php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if ($id) {
    // Optionally fetch image and delete it from uploads folder first
    $stmt = $pdo->prepare("SELECT image FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $service = $stmt->fetch();
    
    if ($service && !empty($service['image'])) {
        $file_path = '../../assets/uploads/' . $service['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }

    // Delete record from DB
    $delete = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $delete->execute([$id]);
}

header("Location: index.php");
exit();
?>
