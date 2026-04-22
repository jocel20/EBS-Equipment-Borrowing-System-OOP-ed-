<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'borrow_system';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function connect() {
        // Create a new mysqli connection
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        // Check for connection errors
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        return $this->conn;
    }
}
?>