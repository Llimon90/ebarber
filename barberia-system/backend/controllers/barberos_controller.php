<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';
include_once '../models/Barbero.php';

$database = new Database();
$db = $database->getConnection();

$barbero = new Barbero($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $stmt = $barbero->obtenerTodos();
        $barberos = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $barbero_item = array(
                "id" => $row['id'],
                "nombre" => $row['nombre'],
                "especialidad" => $row['especialidad'],
                "telefono" => $row['telefono'],
                "email" => $row['email'],
                "horario_disponible" => $row['horario_disponible']
            );
            array_push($barberos, $barbero_item);
        }
        
        http_response_code(200);
        echo json_encode($barberos);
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