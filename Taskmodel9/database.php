<?php

class Database {
    private static $instance = null;
    private $conn;

    private $host;
    private $db;
    private $user;
    private $pass;
    private $charset;

    private function __construct() {
    $this->host = 'localhost';
    $this->db   = 'mydb';
    $this->user = 'root';
    $this->pass = '';

    $dsn = "mysql:host={$this->host};dbname={$this->db}";

    try {
        $this->conn = new PDO(
            $dsn,
            $this->user,
            $this->pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
    } catch (PDOException $e) {
        die("DB Connection failed: " . $e->getMessage());
    }
}


    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function getAllUsers() {
        $stmt = $this->query("SELECT * FROM contacts");
        return $stmt->fetchAll();
    }
}
?>
