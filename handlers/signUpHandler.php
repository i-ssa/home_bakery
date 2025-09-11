<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../autoload.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['signUp'])){
        $fullname = $_POST["fullname"];
        $username = $_POST["username"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $cpassword = $_POST["cpassword"];
        
        // Include the required files
        require_once '../classes/signUpController.php';
        require_once '../classes/emailServices.php';  // This should match your file
        
        $signUpController = new signUpController($fullname, $username, $email, $password, $cpassword);
        
        $emailService = new EmailService($conf);

        // Call the email function
        $emailSent = $emailService->sendWelcomeEmail(
            $signUpController->getEmail(), 
            $signUpController->getFullname(), 
            $signUpController->getUsername()
        );
        
        if($emailSent) {
            echo "Sign up successful! Check your email.";
        } else {
            echo "Sign up completed but email failed to send.";
        }
    }
}
?>
