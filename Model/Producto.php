<?php
// model/Productos.php

class Producto {
    private $conn;
    private $table_name = "productos";

    public $id;
    public $codigo;
    public $producto;
    public $precio;
    public $cantidad;

    public function __construct($db) {
        $this->conn = $db;
    }

 // Método para Guardar un Producto nuevo (Verificado)
    public function guardar() {
        $query = "INSERT INTO " . $this->table_name . " (codigo, producto, precio, cantidad) VALUES (:codigo, :producto, :precio, :cantidad)";
        
        $stmt = $this->conn->prepare($query);

        $this->codigo = htmlspecialchars(strip_tags($this->codigo));
        $this->producto = htmlspecialchars(strip_tags($this->producto));
        $this->precio = htmlspecialchars(strip_tags($this->precio));
        $this->cantidad = htmlspecialchars(strip_tags($this->cantidad));

        $stmt->bindParam(":codigo", $this->codigo);
        $stmt->bindParam(":producto", $this->producto);
        $stmt->bindParam(":precio", $this->precio);
        $stmt->bindParam(":cantidad", $this->cantidad);

        return $stmt->execute();
    }

    // Método para Editar (¡CORREGIDO AQUÍ!)
    public function editar() {
        // CORRECCIÓN: Se cambió 'quantity' por 'cantidad' para que coincida exactamente con tu phpMyAdmin
        $query = "UPDATE " . $this->table_name . " SET codigo = :codigo, producto = :producto, precio = :precio, cantidad = :cantidad WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->codigo = htmlspecialchars(strip_tags($this->codigo));
        $this->producto = htmlspecialchars(strip_tags($this->producto));
        $this->precio = htmlspecialchars(strip_tags($this->precio));
        $this->cantidad = htmlspecialchars(strip_tags($this->cantidad));

        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":codigo", $this->codigo);
        $stmt->bindParam(":producto", $this->producto);
        $stmt->bindParam(":precio", $this->precio);
        $stmt->bindParam(":cantidad", $this->cantidad);

        return $stmt->execute();
    }

  public function buscarTodos() {
        try {
            // Asegúrate de que los campos coincidan exactamente con tu base de datos
            $query = "SELECT id, codigo, producto, precio, cantidad FROM " . $this->table_name . " ORDER BY id DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            
            $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Si por alguna razón da falso, devolvemos un arreglo vacío para que no rompa el JS
            return $resultado ? $resultado : [];
            
        } catch (PDOException $e) {
            // Si da error, devolvemos un arreglo vacío para que el JSON siga siendo válido
            return [];
        }
    }

    public function buscarPorId($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $id = htmlspecialchars(strip_tags($id));
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>