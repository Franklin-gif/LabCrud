<?php
// model/conexion.php

class DB {
    private $host = "localhost";
    private $db_name = "productosdb";
    private $username = "root";
    private $password = ""; 
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            header("Content-Type: application/json; charset=UTF-8");
            echo json_encode([
                "success" => false,
                "message" => "Error crítico de conexión a la base de datos MySQL.",
                "errors" => [$exception->getMessage()]
            ]);
            exit;
        }
        return $this->conn;
    }
}
?>