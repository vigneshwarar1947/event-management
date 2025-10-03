<?php
// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/vendor/autoload.php';

// DB Connection
$conn = new mysqli("localhost", "root", "vicky1947", "event_db");
if ($conn->connect_error) {
    die("DB connection failed: " . $conn->connect_error);
}

// Sample Booking Data
$name = "Test User";
$email = "random19477q@gmail.com";
$contact = "1234567890";
$address = "Test Address";
$venue_id = 1;
$schedule = date("Y-m-d H:i:s", strtotime("+3 days"));
$duration = "2 hours";

// Prepared Statement to insert booking
$stmt = $conn->prepare("INSERT INTO venue_booking (venue_id, name, address, email, contact, datetime, duration) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $venue_id, $name, $address, $email, $contact, $schedule, $duration);
if (!$stmt->execute()) {
    die("DB Error: " . $stmt->error);
} else {
    echo "✅ Booking saved to DB<br>";
}

$mail = new PHPMailer(true);

try {
    // SMTP Configuration
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'mr.vigneshwarar@gmail.com';  // Your Gmail
    $mail->Password   = 'pitymwkfsxszpaae';           // Your App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // ✅ 1. Send Email to Admin
    $mail->setFrom('mr.vigneshwarar@gmail.com', 'Booking System');
    $mail->addAddress('mr.vigneshwarar@gmail.com'); // Admin email
    $mail->addReplyTo($email, $name);               // Reply to user

    $mail->isHTML(true);
    $mail->Subject = 'New Booking Received';
    $mail->Body    = "
        <h3>New Booking Notification</h3>
        <p><strong>Name:</strong> $name<br>
        <strong>Email:</strong> $email<br>
        <strong>Contact:</strong> $contact<br>
        <strong>Address:</strong> $address<br>
        <strong>Venue ID:</strong> $venue_id<br>
        <strong>Schedule:</strong> $schedule<br>
        <strong>Duration:</strong> $duration</p>
    ";
    $mail->send();
    echo "✅ Admin notified<br>";

    // ✅ 2. Send Receipt to User
    $mail->clearAddresses(); // Clear admin email
    $mail->addAddress($email); // User email
    $mail->Subject = 'Your Booking Receipt';
    $mail->Body = "
        <h3>Hi $name,</h3>
        <p>Thank you for booking with us. Here’s your receipt:</p>
        <p><strong>Venue ID:</strong> $venue_id<br>
        <strong>Schedule:</strong> $schedule<br>
        <strong>Duration:</strong> $duration</p>
        <p>We’ll contact you soon to confirm availability.</p>
        <br>
        <p style='font-size:12px;color:#888;'>This is an automated receipt. Please do not reply.</p>
    ";
    $mail->send();
    echo "✅ Receipt sent to user";

} catch (Exception $e) {
    echo "❌ Email failed: {$mail->ErrorInfo}";
}
