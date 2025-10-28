<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, PUT, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Cliente.php';
include_once '../models/Visita.php';
include_once '../models/Promocion.php';

$database = new Database();
$db = $database->getConnection();

$cliente = new Cliente($db);
$visita = new Visita($db);
$promocion = new Promocion($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if(isset($_GET['qr_code'])) {
            // Buscar cliente por QR
            $stmt = $cliente->buscarPorQR($_GET['qr_code']);
            
            if($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Obtener número de visitas
                $visitas_data = $visita->obtenerVisitasCliente($row['id']);
                $total_visitas = $visitas_data['total_visitas'];
                
                // Verificar promociones
                $promocion_activa = $promocion->verificarPromocion($total_visitas);
                
                $cliente_data = array(
                    "id" => $row['id'],
                    "nombre" => $row['nombre'],
                    "telefono" => $row['telefono'],
                    "email" => $row['email'],
                    "puntos" => $row['puntos'],
                    "qr_code" => $row['qr_code'],
                    "total_visitas" => $total_visitas,
                    "promocion_activa" => $promocion_activa
                );
                
                http_response_code(200);
                echo json_encode($cliente_data);
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Cliente no encontrado"));
            }
        } else {
            // Obtener todos los clientes
            $stmt = $cliente->obtenerTodos();
            $clientes = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $visitas_data = $visita->obtenerVisitasCliente($row['id']);
                
                $cliente_item = array(
                    "id" => $row['id'],
                    "nombre" => $row['nombre'],
                    "telefono" => $row['telefono'],
                    "email" => $row['email'],
                    "puntos" => $row['puntos'],
                    "fecha_registro" => $row['fecha_registro'],
                    "total_visitas" => $visitas_data['total_visitas']
                );
                array_push($clientes, $cliente_item);
            }
            
            http_response_code(200);
            echo json_encode($clientes);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->nombre) && !empty($data->telefono)) {
            $cliente->nombre = $data->nombre;
            $cliente->telefono = $data->telefono;
            $cliente->email = $data->email ?? '';
            
            if($cliente->crear()) {
                http_response_code(201);
                echo json_encode(array(
                    "message" => "Cliente creado exitosamente",
                    "qr_code" => $cliente->qr_code,
                    "id" => $cliente->id
                ));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Error al crear cliente"));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Datos incompletos"));
        }
        break;
        
    case 'OPTIONS':
        http_response_code(200);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Método no permitido"));
        break;
}
?>