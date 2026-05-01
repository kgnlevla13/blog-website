<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once("../db_conn.php");
include_once("../admin/data/User.php");
include_once("../admin/data/setting.php");
require '../phpmailer/src/Exception.php';
require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';

$smtpSettings = fetchSMTPSettings($conn);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uname = $_POST['uname'];
    $email = $_POST['email'];

    if (empty($uname) || empty($email)) {
        header("Location: ../forgot.php?error=All fields are required&uname=$uname&email=$email");
        exit;
    }

    $user = getUserByUsernameAndEmail($conn, $uname, $email);
    if (!$user) {
        header("Location: ../forgot.php?error=User not found&uname=$uname&email=$email");
        exit;
    }

    $token = bin2hex(random_bytes(50));
    $user_id = $user['id'];

    storeResetToken($conn, $user_id, $token);

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = htmlspecialchars($smtpSettings['smtp_host']);
        $mail->SMTPAuth = true;
        $mail->Username = htmlspecialchars($smtpSettings['smtp_username']);
        $mail->Password = htmlspecialchars($smtpSettings['smtp_password']);
        $mail->SMTPSecure = 'tls';
        $mail->Port = intval($smtpSettings['smtp_port']);

        $mail->setFrom('testshoppingapp@hotmail.com', 'Levla Blog');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Request';
        $mail->Body = "Click <a href='http://localhost:81/blog-website/reset_password.php?token=$token' target='_blank'>here</a> to reset your password.";

        $mail->send();
        header("Location: ../forgot.php?success=Password reset link has been sent to your email. Please check your spam folder if you do not see it in your inbox.");
    } catch (Exception $e) {
        header("Location: ../forgot.php?error=Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }
}

function getUserByUsernameAndEmail($conn, $uname, $email)
{
    $sql = "SELECT * FROM users WHERE username = ? AND email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$uname, $email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function storeResetToken($conn, $user_id, $token)
{
    $sql = "INSERT INTO password_resets (user_id, token) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id, $token]);
}
