<?php
require_once 'database.php'; // Include the Database class

class SignUpController {
    private $fullname;
    private $username;
    private $email;
    private $password;
    private $cpassword;
    private $db;
    
    public function __construct($fullname, $username, $email, $password, $cpassword, $config) {
        $this->fullname = $fullname;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->cpassword = $cpassword;
        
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
        $query = "INSERT INTO users (fullname, username, email, password_hash) 
                  VALUES (:fullname, :username, :email, :password_hash)";
        
        $stmt = $this->db->prepare($query);
        
        // Hash the password
        $hashedPwd = password_hash($this->password, PASSWORD_DEFAULT);
        
        // Bind parameters
        $stmt->bindParam(':fullname', $this->fullname);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password_hash', $hashedPwd);
        
        // Execute the query
        if ($stmt->execute()) {
            return true;
        }
        
        return "Error creating user: " . $stmt->errorInfo()[2];
    }
    
    // Getters
    public function getFullname() { return $this->fullname; }
    public function getUsername() { return $this->username; }
    public function getEmail() { return $this->email; }
}
?>