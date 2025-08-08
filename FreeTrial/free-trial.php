<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $gender  = $_POST['gender'];
    $course  = $_POST['course'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'abdullahbintabassam@gmail.com';      // 🔁 Replace with your Gmail
        $mail->Password = 'usfqokjunjzquktg';        // 🔁 Replace with your Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Sender & Recipient
        $mail->setFrom('quranworld@gmail.com', 'Quran World');
        $mail->addAddress('abdullahbintabassam@gmail.com');     // 🔁 You can keep same or use another email

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Free Trial Request';
        $mail->Body = "
            <h3>Free Trial Request Details</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Gender:</strong> $gender</p>
            <p><strong>Course:</strong> $course</p>
            <p><strong>Message:</strong><br>$message</p>
        ";

        $mail->send();
        echo "<script>alert('✅ Your request has been sent successfully!'); window.location.href='free-trial.html';</script>";
    } catch (Exception $e) {
        echo "<script>alert('❌ Failed to send your request. Mailer Error: {$mail->ErrorInfo}'); window.location.href='free-trial.html';</script>";
    }
} else {
    header("Location: free-trial.html");
    exit();
}
?>
