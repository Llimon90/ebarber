<?php
class Promocion {
    private $conn;
    private $table_name = "promociones";

    public $id;
    public $nombre;
    public $descripcion;
    public $visitas_requeridas;
    public $descuento_porcentaje;
    public $producto_gratis;
    public $activa;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function obtenerPromocionesActivas() {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE activa = 1 
                 ORDER BY visitas_requeridas ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    public function verificarPromocion($total_visitas) {
        $query = "SELECT * FROM " . $this->table_name . " 
                 WHERE visitas_requeridas <= ? AND activa = 1 
                 ORDER BY visitas_requeridas DESC 
                 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $total_visitas);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }
}
?>