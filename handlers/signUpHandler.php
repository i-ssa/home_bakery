<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../autoload.php';
require_once '../conf.php'; // Include your configuration

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['signUp'])){
        $fullname = trim($_POST["fullname"]);
        $username = trim($_POST["username"]);
        $email = trim($_POST["email"]);
        $password = $_POST["password"];
        $cpassword = $_POST["cpassword"];
        
        // Include the required files
        require_once '../classes/signUpController.php';
        require_once '../classes/emailServices.php';
        
        // Pass the $conf array to the controller
        $signUpController = new SignUpController($fullname, $username, $email, $password, $cpassword, $conf);
        
        // Attempt to sign up the user
        $signUpResult = $signUpController->signUpUser();
        
        if ($signUpResult === true) {
            // Send welcome email with verification code
            $emailService = new EmailService($conf);
            $emailSent = $emailService->sendWelcomeEmail(
                $signUpController->getEmail(), 
                $signUpController->getFullname(), 
                $signUpController->getUsername(),
                $signUpController->getVerificationCode() // Add verification code parameter
            );
            
            if($emailSent) {
                header("Location: ../pages/signUpPage.php?success=1");
            } else {
                header("Location: ../pages/signUpPage.php?success=1&email_failed=1");
            }
            exit();
        } else {
            // Redirect back with error message
            header("Location: ../pages/signUpPage.php?error=" . urlencode($signUpResult));
            exit();
        }
    }
}
?>