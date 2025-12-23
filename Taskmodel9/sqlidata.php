<?php
class DatabaseMySQLi {
    private static $instance = null;
    private $conn;
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $db   = 'mydb';


    private function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);


        if ($this->conn->connect_error) {
            die("MySQLi Connection failed: " . $this->conn->connect_error);
        }
    }


    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new DatabaseMySQLi();
        }
        return self::$instance;
    }

   
    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        if (!empty($params)) {
            $types = str_repeat('s', count($params)); 
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result;
    }
    public function getAllUsers() {
        $result = $this->query("SELECT * FROM contacts");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getProducts($search = "", $limit = 10, $offset = 0) {

    if ($search !== "") {
        $sql = "SELECT * FROM products
                WHERE name LIKE ?
                LIMIT $limit OFFSET $offset";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $searchParam = "%$search%";
        $stmt->bind_param("s", $searchParam);
    } else {
        $sql = "SELECT * FROM products
                LIMIT $limit OFFSET $offset";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }
    }

    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

public function getContacts($search = "", $limit = 10, $offset = 0) {

    if ($search !== "") {
        $sql = "SELECT * FROM contacts
                WHERE name LIKE ? OR email LIKE ?
                LIMIT $limit OFFSET $offset";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }

        $searchParam = "%$search%";
        $stmt->bind_param("ss", $searchParam, $searchParam);

    } else {
        $sql = "SELECT * FROM contacts
                LIMIT $limit OFFSET $offset";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Prepare failed: " . $this->conn->error);
        }
    }

    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}



}
?>
