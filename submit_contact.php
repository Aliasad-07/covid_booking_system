<?php
// submit_contact.php

// Required PHPMailer files ko include karein
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Aapke PHPMailer files ka path sahi karna zaroori hai.
// Agar aapne PHPMailer ko composer se install nahi kiya hai, toh path kuch aisa hoga:
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';


// Check karein agar form submit hua hai POST method se
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Form data ko sanitize aur collect karein
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : 'N/A';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : 'N/A';
    $subject_type = isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : 'General Inquiry';
    $message_content = isset($_POST['message']) ? htmlspecialchars($_POST['message']) : 'No message content provided.';

    // Email Body ko HTML format mein taiyar karein
    $email_body = "
        <html>
        <head>
            <title>New Contact Inquiry - COVID Care System</title>
        </head>
        <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
            <div style='max-width: 600px; margin: auto; background: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-top: 5px solid #10b981;'>
                <h2 style='color: #10b981;'>A New Contact Inquiry Has Arrived
</h2>
                <p>You have received a new message from your COVID Care System website.
</p>
                <hr style='border: 0; border-top: 1px solid #eee; margin: 15px 0;'>

                <table style='width: 100%; border-collapse: collapse;'>
                    <tr>
                        <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold; width: 30%;'>Naam:</td>
                        <td style='padding: 8px; border-bottom: 1px solid #eee;'>{$name}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;'>Email:</td>
                        <td style='padding: 8px; border-bottom: 1px solid #eee;'><a href='mailto:{$email}'>{$email}</a></td>
                    </tr>
                    <tr>
                        <td style='padding: 8px; border-bottom: 1px solid #eee; font-weight: bold;'>Subject Type:</td>
                        <td style='padding: 8px; border-bottom: 1px solid #eee;'>{$subject_type}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px; font-weight: bold; vertical-align: top;'>Message:</td>
                        <td style='padding: 8px; white-space: pre-wrap;'>{$message_content}</td>
                    </tr>
                </table>

                <p style='margin-top: 20px; font-size: 12px; color: #777;'>This message was sent through the contact form on your COVID Care System website.
</p>
            </div>
        </body>
        </html>
    ";


    $mail = new PHPMailer(true);

    try {
        // Server settings (Mainly for Gmail SMTP)
        $mail->isSMTP();                                            // SMTP use karein
        $mail->Host       = 'smtp.gmail.com';                     // Sahi SMTP server
        $mail->SMTPAuth   = true;                                   // SMTP authentication zaroori hai
        // *** YAHAN APNA GMAIL YA CUSTOM EMAIL AUR APP PASSWORD DAALEIN ***
        // Agar aap Gmail use kar rahe hain, toh yeh aapka asli password nahi, balki 'App Password' hoga.
        $mail->Username   = 'shayankhan559955@gmail.com';         // SMTP username (Aapka sending email)
        $mail->Password   = 'qdkdkdnwqqyoddry';              // SMTP password (Ya App Password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            // SSL/TLS enable karein
        $mail->Port       = 465;                                    // TCP port connect karne ke liye

        // Recipients
        $mail->setFrom($email, $name); // User ka email as 'Reply-To' set karein
        $mail->addAddress('shayankhan559955@gmail.com', 'Shayan Khan - Contact Admin');     // Jisko mail bhejni hai (Aapka email)

        // Content
        $mail->isHTML(true);                                  // Email format HTML set karein
        $mail->Subject = "New Inquiry: " . $subject_type;
        $mail->Body    = $email_body;
        $mail->AltBody = "Name: {$name}\nEmail: {$email}\nSubject: {$subject_type}\nMessage: {$message_content}";

        $mail->send();

        // Agar mail success ho jaye toh user ko contact page par wapas bhej dein
        // Success message ke saath: '?status=success'
        header('Location: contact.php?status=success');
        exit;

    } catch (Exception $e) {
        // Agar koi error aaye toh user ko contact page par wapas bhej dein
        // Error message ke saath: '?status=error'
        // Error message ko log karna behtar practice hai, user ko sirf generic error dikhayein
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        header('Location: contact.php?status=error');
        exit;
    }

} else {
    // Agar direct access ho toh index page par bhej dein
    header('Location: index.php');
    exit;
}
?>