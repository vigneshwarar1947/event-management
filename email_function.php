<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Check for PHPMailer files
$autoload_path = 'vendor/autoload.php';
if (!file_exists($autoload_path)) {
    error_log("PHPMailer autoload not found at $autoload_path");
    require 'vendor/PHPMailer/src/PHPMailer.php';
    require 'vendor/PHPMailer/src/SMTP.php';
    require 'vendor/PHPMailer/src/Exception.php';
} else {
    require $autoload_path;
}

try {
    $mail = new PHPMailer(true);
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = function($str, $level) {
        error_log("PHPMailer: $str");
    };
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'mr.vigneshwarar@gmail.com';
    $mail->Password = 'yhqokzakpfzutdio';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->Timeout = 10;

    $mail->setFrom('mr.vigneshwarar@gmail.com', 'Event Management System');
    $mail->addAddress('mr.vigneshwarar@gmail.com'); // Test with your email
    $mail->addReplyTo('mr.vigneshwarar@gmail.com', 'Event Management System');

    $mail->isHTML(true);
    $mail->Subject = 'Test Email';
    $mail->Body = "
        <h2>Test Email</h2>
        <p>This is a test email from your Event Management System.</p>
        <p>If you receive this, PHPMailer is working!</p>
    ";
    $mail->AltBody = "This is a test email from your Event Management System.\nIf you receive this, PHPMailer is working!";

    $mail->send();
    echo "Test email sent successfully!";
    error_log("Test email sent successfully to mr.vigneshwarar@gmail.com");
} catch (Exception $e) {
    echo "Test email failed: {$mail->ErrorInfo}";
    error_log("Test email failed: {$mail->ErrorInfo}");
}
?>