<?php
include_once('../config/database.php');

function generarQRCliente($cliente_id, $nombre) {
    // En un entorno real, usarías una librería como phpqrcode
    // Por ahora, simulamos la generación del QR
    
    $qr_data = "BARBERIA:" . $cliente_id . ":" . $nombre;
    $qr_filename = "qr_" . $cliente_id . ".png";
    
    // Simular generación de QR (en producción, usar phpqrcode)
    // require_once 'phpqrcode/qrlib.php';
    // QRcode::png($qr_data, $qr_filename);
    
    return array(
        'qr_data' => $qr_data,
        'qr_filename' => $qr_filename
    );
}

function escanearQR($qr_data) {
    // Decodificar datos del QR
    $parts = explode(':', $qr_data);
    
    if(count($parts) >= 3 && $parts[0] === 'BARBERIA') {
        return array(
            'cliente_id' => $parts[1],
            'nombre' => $parts[2]
        );
    }
    
    return null;
}
?>