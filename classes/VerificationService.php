<?php
class VerificationService {
    private $db;
    
    public function __construct($db_connection) {
        $this->db = $db_connection;
    }
    
    // Generate a 6-digit verification code
    public function generateVerificationCode() {
        return str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
    }
    
    // Store verification code in database
    public function storeVerificationCode($user_id, $code) {
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour')); // Code expires in 1 hour
        
        $query = "UPDATE users 
                 SET verification_code = :code, 
                     verification_code_expires = :expires_at,
                     email_verified = false
                 WHERE id = :user_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':expires_at', $expires_at);
        $stmt->bindParam(':user_id', $user_id);
        
        return $stmt->execute();
    }
    
    // Verify the code entered by user
    public function verifyCode($username, $code) {
        $query = "SELECT id, verification_code, verification_code_expires 
                 FROM users 
                 WHERE username = :username 
                 AND email_verified = false";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Check if code matches and hasn't expired
            if ($user['verification_code'] === $code) {
                if (strtotime($user['verification_code_expires']) > time()) {
                    // Mark email as verified
                    $updateQuery = "UPDATE users 
                                   SET email_verified = true, 
                                       verification_code = NULL,
                                       verification_code_expires = NULL
                                   WHERE id = :user_id";
                    
                    $updateStmt = $this->db->prepare($updateQuery);
                    $updateStmt->bindParam(':user_id', $user['id']);
                    
                    if ($updateStmt->execute()) {
                        return [
                            'success' => true,
                            'message' => 'Email verified successfully!'
                        ];
                    }
                } else {
                    return [
                        'success' => false,
                        'message' => 'Verification code has expired. Please request a new one.'
                    ];
                }
            } else {
                return [
                    'success' => false,
                    'message' => 'Invalid verification code. Please try again.'
                ];
            }
        }
        
        return [
            'success' => false,
            'message' => 'User not found or already verified.'
        ];
    }
    
    // Resend verification code
    public function resendVerificationCode($user_id) {
        $new_code = $this->generateVerificationCode();
        return $this->storeVerificationCode($user_id, $new_code);
    }
}
?>