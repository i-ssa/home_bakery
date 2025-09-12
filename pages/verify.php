<?php
require_once '../autoload.php';
require_once '../conf.php';

$pageTitle = "Email Verification";
ob_start();

// Initialize services
$database = new Database($conf);
$db = $database->getConnection();

// Check if VerificationService class exists, if not create a simple version
if (!class_exists('VerificationService')) {
    class VerificationService {
        private $db;
        
        public function __construct($db_connection) {
            $this->db = $db_connection;
        }
        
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
    }
}

$verificationService = new VerificationService($db);

$message = '';
$message_type = '';

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['verify'])) {
        $username = trim($_POST['username']);
        $code = trim($_POST['verification_code']);
        
        $result = $verificationService->verifyCode($username, $code);
        
        if ($result['success']) {
            $message = $result['message'];
            $message_type = 'success';
        } else {
            $message = $result['message'];
            $message_type = 'danger';
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="logo-container">
            <img src="../images/home_bakery_logo.png" alt="Home Bakery & Coffee" class="logo">
            <h1 class="auth-title">Verify Your Email</h1>
            <p class="auth-subtitle">Enter your verification code</p>
        </div>
        
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                       required placeholder="Enter your username">
            </div>
            
            <div class="mb-3">
                <label for="verification_code" class="form-label">Verification Code</label>
                <input type="text" class="form-control" id="verification_code" name="verification_code" 
                       required placeholder="Enter 6-digit code" maxlength="6" 
                       pattern="[0-9]{6}" title="Please enter a 6-digit number">
                <div class="form-text">Check your email for the 6-digit verification code</div>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" name="verify" class="btn btn-primary">Verify Account</button>
            </div>
        </form>
        
        <div class="auth-footer">
            <p>Return to <a href="signIn.php" class="auth-link">Sign In</a></p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include '../templates/layout.php';