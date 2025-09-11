<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../plugins/PHPMailer/vendor/autoload.php';

function sendWelcomeEmail($email, $fullname, $username) {
    $mail = new PHPMailer(true);
    
    try {
        //Server settings (keep your existing settings)
        $mail->SMTPDebug = 0; // Change to 0 to disable debug output
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'issa.mohamed.abdullahi@gmail.com';
        $mail->Password   = 'dgqtvbnknrihhfch';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        //Recipients - NOW DYNAMIC
        $mail->setFrom('issa.mohamed.abdullahi@gmail.com', 'HOME BAKERY');
        $mail->addAddress($email, $fullname); // Use the user's email and name
        
        //Content - NOW PERSONALIZED
        $mail->isHTML(true);
        $mail->Subject = 'Welcome to HOME BAKERY!';
        $mail->Body    = "
            <h2>Welcome to HOME BAKERY, {$fullname}!</h2>
            <p>Thank you for signing up with us.</p>
            <p><strong>Your account details:</strong></p>
            <ul>
                <li>Username: {$username}</li>
                <li>Email: {$email}</li>
            </ul>
            <p>We're excited to have you as part of our bakery family!</p>
            <p>Best regards,<br>The HOME BAKERY Team</p>
        ";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>