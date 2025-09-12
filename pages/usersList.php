<?php
require_once '../autoload.php';
require_once '../conf.php';

class UsersList {
    private $db;
    
    public function __construct($config) {
        $database = new Database($config);
        $this->db = $database->getConnection();
    }
    
    public function getUsers() {
        $query = "SELECT id, fullname, username, email, created_at 
                  FROM users 
                  ORDER BY created_at ASC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function displayUsersList() {
        $users = $this->getUsers();
        
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Registered Users</title>
        </head>
        <body>
            <h1>Registered Users</h1>
            <hr>
            
            <?php if (count($users) > 0): ?>
                <table border="1" rules="all">
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Join Date</th>
                    </tr>
                    <?php foreach ($users as $index => $user): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No users have signed up yet.</p>
            <?php endif; ?>
            
            <hr>
            <a href="signUpPage.php">Back to Sign Up</a>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
}

// Display the page
$usersList = new UsersList($conf);
echo $usersList->displayUsersList();
?>