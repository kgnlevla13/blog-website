<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$logged = false;
if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
    $logged = true;
    $user_id = $_SESSION['user_id'];
}
$notFound = 0;

include_once("db_conn.php");

header('Content-Type: application/json');

$name = isset($_POST['contact-name']) ? trim($_POST['contact-name']) : '';
$phone = isset($_POST['contact-phone']) ? trim($_POST['contact-phone']) : '';
$email = isset($_POST['contact-email']) ? trim($_POST['contact-email']) : '';
$message = isset($_POST['contact-message']) ? trim($_POST['contact-message']) : '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid email format.'
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO contact (name, phone, email, message) VALUES (:name, :phone, :email, :message)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':message', $message);
    $stmt->execute();

    echo json_encode([
        'status' => 'success',
        'message' => 'Your message has been sent successfully!'
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'There was an error sending your message: ' . $e->getMessage()
    ]);
}

$conn = null;
?>
