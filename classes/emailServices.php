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
    
    public function sendWelcomeEmail($email, $fullname, $username) {
        try {
            // Recipients
            $this->mailer->clearAddresses(); // Clear previous recipients
            $this->mailer->addAddress($email, $fullname);
            
            // Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Welcome to HOME BAKERY!';
            $this->mailer->Body    = $this->getWelcomeEmailTemplate($fullname, $username, $email);
            
            $this->mailer->send();
            return true;
        } catch (Exception $e) {
            error_log("Email Error: {$this->mailer->ErrorInfo}");
            return false;
        }
    }
    
    private function getWelcomeEmailTemplate($fullname, $username, $email) {
        return "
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
    }
}