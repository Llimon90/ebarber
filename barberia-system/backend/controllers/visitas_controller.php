<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Visita.php';
include_once '../models/Cliente.php';
include_once '../models/Promocion.php';

$database = new Database();
$db = $database->getConnection();

$visita = new Visita($db);
$cliente = new Cliente($db);
$promocion = new Promocion($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->cliente_id) && !empty($data->barbero_id) && !empty($data->servicio_id)) {
            $visita->cliente_id = $data->cliente_id;
            $visita->barbero_id = $data->barbero_id;
            $visita->servicio_id = $data->servicio_id;
            
            if($visita->registrar()) {
                // Obtener datos actualizados del cliente
                $stmt = $cliente->buscarPorQR($data->qr_code ?? '');
                $cliente_data = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $visitas_data = $visita->obtenerVisitasCliente($data->cliente_id);
                $total_visitas = $visitas_data['total_visitas'];
                
                $promocion_activa = $promocion->verificarPromocion($total_visitas);
                
                http_response_code(201);
                echo json_encode(array(
                    "message" => "Visita registrada exitosamente",
                    "puntos_otorgados" => 10,
                    "total_visitas" => $total_visitas,
                    "puntos_totales" => $cliente_data['puntos'],
                    "promocion_activa" => $promocion_activa
                ));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Error al registrar visita"));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Datos incompletos"));
        }
        break;
        
    case 'GET':
        if(isset($_GET['cliente_id'])) {
            $stmt = $visita->obtenerHistorial($_GET['cliente_id']);
            $visitas = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $visita_item = array(
                    "id" => $row['id'],
                    "fecha_visita" => $row['fecha_visita'],
                    "servicio" => $row['servicio'],
                    "barbero" => $row['barbero'],
                    "puntos_otorgados" => $row['puntos_otorgados']
                );
                array_push($visitas, $visita_item);
            }
            
            http_response_code(200);
            echo json_encode($visitas);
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