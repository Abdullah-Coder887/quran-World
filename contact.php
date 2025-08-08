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
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'abdullahbintabassam@gmail.com';          // your Gmail
        $mail->Password   = 'usfqokjunjzquktg';       // your App Password (no spaces)
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom($email, $name);
        $mail->addAddress('abdullahtabassam79@gmail.com');           // where the form goes

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Quran World Contact Form: $subject";
        $mail->Body = "
            <h3>New Contact Form Submission</h3>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Subject:</strong> $subject</p>
            <p><strong>Message:</strong><br>$message</p>
        ";

        $mail->send();
        header("Location: contact.html?status=success");
        exit();
    } catch (Exception $e) {
        header("Location: contact.html?status=fail");
        exit();
    }
}
?>


<!-- Success Alert -->
    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
      <script>
        alert("Your message has been sent successfully!");
      </script>
    <?php elseif (isset($_GET['status']) && $_GET['status'] == 'fail'): ?>
      <script>
        alert("Failed to send your message. Please try again.");
      </script>
    <!-- <?php endif; ?> -->

<!-- //usfqokjunjzquktg -->