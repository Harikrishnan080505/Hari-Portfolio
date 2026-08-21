<?php
require_once "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $email === "" || $subject === "" || $message === "") {
    exit("All fields are required. <a href='../index.html#contact'>Go back</a>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid email address. <a href='../index.html#contact'>Go back</a>");
}

$stmt = $conn->prepare(
    "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $name, $email, $subject, $message);

if ($stmt->execute()) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Message Sent</title>";
    echo "<style>body{font-family:Arial;background:#0b1020;color:#fff;display:grid;place-items:center;height:100vh}.box{padding:40px;text-align:center;background:#11182b;border:1px solid #26314d;border-radius:18px}a{color:#8f9bff}</style></head>";
    echo "<body><div class='box'><h1>Message Sent ✓</h1><p>Thank you, $name. Your message was saved successfully.</p><a href='../index.html'>Return to Portfolio</a></div></body></html>";
} else {
    echo "Unable to save your message. Please try again.";
}

$stmt->close();
$conn->close();
?>
