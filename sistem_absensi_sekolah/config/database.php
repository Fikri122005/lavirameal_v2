<?php
/**
 * Database Wrapper Class
 * Menambahkan compatibility layer untuk query() dan bind() methods
 * 
 * Letakkan file ini sebelum class Database atau gunakan untuk wrap Database
 */

class Database {
    private $host = 'localhost';
    private $db_name = 'sistem_absensi_sekolah';
    private $username = 'root';
    private $password = '';
    private $conn = null;
    private $stmt = null;

    /**
     * Get atau create PDO connection
     */
    public function getConnection() {
        if ($this->conn instanceof PDO) {
            return $this->conn;
        }
        
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Database connection error: ' . $e->getMessage());
        }
        
        return $this->conn;
    }

    

    /**
     * Backwards-compatible alias
     */
    public function connect() {
        return $this->getConnection();
    }

    /**
     * Prepare query - menggunakan PDO prepare
     */
    public function query($sql) {
        $this->stmt = $this->getConnection()->prepare($sql);
        return $this;
    }

    /**
     * Alias untuk query() - untuk kompatibilitas
     */
    public function prepare($sql) {
        return $this->query($sql);
    }

    /**
     * Bind parameter ke prepared statement
     * Format: bind(1, $value) atau bind(':param', $value)
     */
    public function bind($param, $value) {
        if (!$this->stmt) {
            throw new Exception('No prepared statement. Call query() first.');
        }
        
        // Jika param adalah integer, konversi ke PDO positional format
        if (is_int($param)) {
            $pdoParam = $param;
            $type = PDO::PARAM_STR;
            
            if (is_int($value)) {
                $type = PDO::PARAM_INT;
            } elseif (is_bool($value)) {
                $type = PDO::PARAM_BOOL;
            } elseif (is_null($value)) {
                $type = PDO::PARAM_NULL;
            }
            
            $this->stmt->bindValue($pdoParam, $value, $type);
        } else {
            // String parameter (named)
            $this->stmt->bindValue($param, $value);
        }
        
        return $this;
    }

    /**
     * Execute prepared statement
     */
    public function execute() {
        if (!$this->stmt) {
            throw new Exception('No prepared statement. Call query() first.');
        }
        
        try {
            return $this->stmt->execute();
        } catch (PDOException $e) {
            error_log('PDO Execute Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Fetch single row
     */
    public function single() {
        if (!$this->stmt) {
            throw new Exception('No prepared statement. Call query() first.');
        }
        
        $this->execute();
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Alias untuk single()
     */
    public function fetch() {
        return $this->single();
    }

    /**
     * Fetch all rows
     */
    public function resultSet() {
        if (!$this->stmt) {
            throw new Exception('No prepared statement. Call query() first.');
        }
        
        $this->execute();
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Alias untuk resultSet()
     */
    public function fetchAll() {
        return $this->resultSet();
    }

    /**
     * Get row count
     */
    public function rowCount() {
        if (!$this->stmt) {
            throw new Exception('No prepared statement. Call query() first.');
        }
        
        return $this->stmt->rowCount();
    }

    /**
     * Get last inserted ID
     */
    public function lastInsertId() {
        return $this->getConnection()->lastInsertId();
    }

    /**
     * Close connection
     */
    public function close() {
        $this->conn = null;
    }
}
?>