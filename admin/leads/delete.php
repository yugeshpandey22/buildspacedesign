<?php
// admin/leads/delete.php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if ($id) {
    $delete = $pdo->prepare("DELETE FROM leads WHERE id = ?");
    $delete->execute([$id]);
}

header("Location: index.php");
exit();
?>
