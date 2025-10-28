<?php
class Barbero {
    private $conn;
    private $table_name = "barberos";

    public $id;
    public $nombre;
    public $especialidad;
    public $telefono;
    public $email;
    public $horario_disponible;
    public $activo;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerTodos() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE activo = 1 
                 ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE id = ? AND activo = 1 
                 LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        
        return $stmt;
    }
}
?>