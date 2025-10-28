<?php
class Visita {
    private $conn;
    private $table_name = "visitas";

    public $id;
    public $cliente_id;
    public $fecha_visita;
    public $barbero_id;
    public $servicio;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function registrar() {
        $query = "INSERT INTO " . $this->table_name . " 
                SET cliente_id=:cliente_id, barbero_id=:barbero_id, servicio=:servicio";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":cliente_id", $this->cliente_id);
        $stmt->bindParam(":barbero_id", $this->barbero_id);
        $stmt->bindParam(":servicio", $this->servicio);
        
        if($stmt->execute()) {
            // Sumar puntos al cliente
            $cliente = new Cliente($this->conn);
            $cliente->sumarPuntos($this->cliente_id);
            
            return true;
        }
        return false;
    }

    public function obtenerVisitasCliente($cliente_id) {
        $query = "SELECT COUNT(*) as total_visitas FROM " . $this->table_name . " 
                 WHERE cliente_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $cliente_id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>