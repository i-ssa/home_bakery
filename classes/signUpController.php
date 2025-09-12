<?php
require_once 'database.php'; // Include the Database class
require_once 'VerificationService.php'; // Include the VerificationService class

class SignUpController {
    private $fullname;
    private $username;
    private $email;
    private $password;
    private $cpassword;
    private $db;
    private $config;
    private $verification_code;
    
    public function __construct($fullname, $username, $email, $password, $cpassword, $config) {
        $this->fullname = $fullname;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->cpassword = $cpassword;
        $this->config = $config;
        
        // Initialize database connection
        $database = new Database($config);
        $this->db = $database->getConnection();
    }
    
    public function signUpUser() {
        // Validate passwords match
        if ($this->password !== $this->cpassword) {
            return "Passwords do not match";
        }
        
        // Check if user already exists
        if ($this->checkUserExists()) {
            return "Username or email already exists";
        }
        
        // Create the user
        return $this->createUser();
    }
    
    private function checkUserExists() {
        $query = "SELECT id FROM users WHERE username = :username OR email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    private function createUser() {
        try {
            // Generate verification code
            $verificationService = new VerificationService($this->db);
            $verification_code = $verificationService->generateVerificationCode();
            
            $query = "INSERT INTO users (fullname, username, email, password_hash, verification_code, verification_code_expires) 
                      VALUES (:fullname, :username, :email, :password_hash, :verification_code, :expires_at)";
            
            $stmt = $this->db->prepare($query);
            
            // Hash the password
            $hashedPwd = password_hash($this->password, PASSWORD_DEFAULT);
            
            // Set expiration (1 hour from now)
            $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Bind parameters
            $stmt->bindParam(':fullname', $this->fullname);
            $stmt->bindParam(':username', $this->username);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':password_hash', $hashedPwd);
            $stmt->bindParam(':verification_code', $verification_code);
            $stmt->bindParam(':expires_at', $expires_at);
            
            // Execute the query
            if ($stmt->execute()) {
                // Store verification code for email
                $this->verification_code = $verification_code;
                return true;
            }
            
            return "Error creating user: " . $stmt->errorInfo()[2];
        } catch (PDOException $e) {
            return "Database error: " . $e->getMessage();
        }
    }
    
    // Getters
    public function getFullname() { return $this->fullname; }
    public function getUsername() { return $this->username; }
    public function getEmail() { return $this->email; }
    public function getVerificationCode() { return $this->verification_code ?? null; }
}
?>