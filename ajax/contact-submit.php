<?php
// ajax/contact-submit.php
require_once '../includes/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Server-side validation
    if(empty($name) || empty($email) || empty($phone) || empty($message)) {
        header("Location: " . BASE_URL . "pages/contact.php?error=empty");
        exit();
    }
    
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: " . BASE_URL . "pages/contact.php?error=invalid_email");
        exit();
    }
    
    if(!preg_match('/^[0-9]{10}$/', $phone)) {
        header("Location: " . BASE_URL . "pages/contact.php?error=invalid_phone");
        exit();
    }

    // In a real application, you would save this to the database or send an email.
    // For now, we will just simulate a success response.
    
    require_once '../includes/db.php';
    $stmt = $pdo->prepare("INSERT INTO leads (name, email, phone, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $message]);

    // Redirect back to contact page with a success message
    header("Location: " . BASE_URL . "pages/contact.php?success=1&name=" . urlencode($name));
    exit();
} else {
    // If not POST request, redirect to home
    header("Location: " . BASE_URL);
    exit();
}
?>
