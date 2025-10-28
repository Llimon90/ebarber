<?php
class Cliente {
    private $conn;
    private $table_name = "clientes";

    public $id;
    public $nombre;
    public $telefono;
    public $email;
    public $fecha_registro;
    public $puntos;
    public $qr_code;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function crear() {
        $query = "INSERT INTO " . $this->table_name . " 
                SET nombre=:nombre, telefono=:telefono, email=:email, 
                    puntos=:puntos, qr_code=:qr_code";
        
        $stmt = $this->conn->prepare($query);
        
        // Generar QR único
        $this->qr_code = uniqid('BARBERIA_');
        $this->puntos = 0;
        
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":telefono", $this->telefono);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":puntos", $this->puntos);
        $stmt->bindParam(":qr_code", $this->qr_code);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function buscarPorQR($qr_code) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE qr_code = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $qr_code);
        $stmt->execute();
        
        return $stmt;
    }

    public function sumarPuntos($cliente_id, $puntos = 10) {
        $query = "UPDATE " . $this->table_name . " SET puntos = puntos + ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $puntos);
        $stmt->bindParam(2, $cliente_id);
        
        return $stmt->execute();
    }
}
?>