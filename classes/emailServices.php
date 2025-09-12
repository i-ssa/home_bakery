<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require '../plugins/PHPMailer/vendor/autoload.php';

class EmailService {
    private $mailer;
    private $conf;
    
    public function __construct($conf) {
        $this->conf = $conf;
        $this->initializeMailer();
    }
    
    private function initializeMailer() {
        $this->mailer = new PHPMailer(true);
        
        // Server settings
        $this->mailer->SMTPDebug = 0;
        $this->mailer->isSMTP();
        $this->mailer->Host       = $this->conf["smtp_host"];
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = $this->conf["smtp_username"];
        $this->mailer->Password   = $this->conf["smtp_password"];
        $this->mailer->SMTPSecure = $this->conf["smtp_encryption"] === "tls" ? 
            PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
        $this->mailer->Port       = $this->conf["smtp_port"];
        
        // Sender
        $this->mailer->setFrom(
            $this->conf["email_from_address"], 
            $this->conf["email_from_name"]
        );
    }
    
    public function sendWelcomeEmail($email, $fullname, $username, $verification_code) {
        try {
            // Recipients
            $this->mailer->clearAddresses(); // Clear previous recipients
            $this->mailer->addAddress($email, $fullname);
            
            // Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Welcome to HOME BAKERY! - Your Verification Code';
            $this->mailer->Body    = $this->getWelcomeEmailTemplate($fullname, $username, $verification_code);
            $this->mailer->AltBody = $this->getWelcomeEmailTextTemplate($fullname, $username, $verification_code);
            
            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            error_log("Email Error: {$this->mailer->ErrorInfo}");
            return false;
        }
    }
    
    private function getWelcomeEmailTemplate($fullname, $username, $verification_code) {
    $verification_url = $this->conf["app_url"] . '/verify.php';
    
    return "
        <h2>Welcome to HOME BAKERY, {$fullname}!</h2>
        <p>Thank you for signing up with us.</p>
        
        <p><strong>Your verification code is:</strong></p>
        <div style='background-color: #f8f9fa; border: 2px dashed #1A4B8C; padding: 20px; text-align: center; font-size: 2rem; font-weight: bold; color: #1A4B8C; margin: 20px 0; border-radius: 8px; letter-spacing: 5px;'>
            {$verification_code}
        </div>
        
        <p style='color: #6c757d; font-size: 0.9rem; font-style: italic;'>
            This code will expire in 1 hour.
        </p>
        
        <p><strong>To verify your account:</strong></p>
        <ol>
            <li>Go to: <a href='{$verification_url}'>{$verification_url}</a></li>
            <li>Enter your username: <strong>{$username}</strong></li>
            <li>Enter the verification code above</li>
        </ol>
        
        <p><strong>Your account details:</strong></p>
        <ul>
            <li>Username: {$username}</li>
        </ul>
        
        <p>We're excited to have you as part of our bakery family!</p>
        <p>Best regards,<br>The HOME BAKERY Team</p>
    ";
}
}
?>