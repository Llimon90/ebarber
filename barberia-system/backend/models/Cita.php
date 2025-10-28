<?php
class Cita {
    private $conn;
    private $table_name = "citas";

    public $id;
    public $cliente_id;
    public $barbero_id;
    public $servicio_id;
    public $fecha_hora;
    public $estado;
    public $notas;
    public $fecha_creacion;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crear() {
        try {
            $query = "INSERT INTO " . $this->table_name . " 
                    SET cliente_id=:cliente_id, barbero_id=:barbero_id, 
                        servicio_id=:servicio_id, fecha_hora=:fecha_hora,
                        estado=:estado, notas=:notas";
            
            $stmt = $this->conn->prepare($query);
            
            $this->estado = 'pendiente';
            
            $stmt->bindParam(":cliente_id", $this->cliente_id);
            $stmt->bindParam(":barbero_id", $this->barbero_id);
            $stmt->bindParam(":servicio_id", $this->servicio_id);
            $stmt->bindParam(":fecha_hora", $this->fecha_hora);
            $stmt->bindParam(":estado", $this->estado);
            $stmt->bindParam(":notas", $this->notas);
            
            return $stmt->execute();
        } catch(PDOException $exception) {
            error_log("Error crear cita: " . $exception->getMessage());
            return false;
        }
    }

    public function obtenerCitasBarbero($barbero_id, $fecha = null) {
        $query = "SELECT c.*, cl.nombre as cliente_nombre, s.nombre as servicio 
                 FROM " . $this->table_name . " c
                 LEFT JOIN clientes cl ON c.cliente_id = cl.id
                 LEFT JOIN servicios s ON c.servicio_id = s.id
                 WHERE c.barbero_id = ?";
        
        if($fecha) {
            $query .= " AND DATE(c.fecha_hora) = ?";
        }
        
        $query .= " ORDER BY c.fecha_hora ASC";
        
        $stmt = $this->conn->prepare($query);
        
        if($fecha) {
            $stmt->bindParam(1, $barbero_id);
            $stmt->bindParam(2, $fecha);
        } else {
            $stmt->bindParam(1, $barbero_id);
        }
        
        $stmt->execute();
        return $stmt;
    }

    public function actualizarEstado($cita_id, $estado) {
        $query = "UPDATE " . $this->table_name . " 
                 SET estado = ? 
                 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $estado);
        $stmt->bindParam(2, $cita_id);
        
        return $stmt->execute();
    }

    public function verificarDisponibilidad($barbero_id, $fecha_hora) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " 
                 WHERE barbero_id = ? AND fecha_hora = ? AND estado != 'cancelada'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $barbero_id);
        $stmt->bindParam(2, $fecha_hora);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'] == 0;
    }
}
?>