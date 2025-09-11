<?php
class Database {
    private $conn;
    private $host;
    private $dbname;
    private $username;
    private $password;

    public function __construct($config) {
        $this->host = $config['db_host'];
        $this->dbname = $config['db_name'];
        $this->username = $config['db_username'];
        $this->password = $config['db_password'];
        $this->connect();
    }

    private function connect() {
        try {
            $this->conn = new PDO(
                "pgsql:host=" . $this->host . ";dbname=" . $this->dbname,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function closeConnection() {
        $this->conn = null;
    }
}
?>