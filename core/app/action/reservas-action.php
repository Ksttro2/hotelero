<?php
header('Content-Type: application/json');

$base = new Database();
$pdo = $base->connect1();

// Listar reservas (estado=3) para FullCalendar Scheduler
// Devuelve: [{id, resourceId, start, end, title, documento, direccion, observacion, estado}]

try{
    // Algunas instalaciones no tienen la columna 'observacion'; no la referenciamos en SQL
    $sql = "SELECT p.id, p.id_habitacion, p.fecha_entrada, p.fecha_salida, p.estado, pe.documento, pe.nombre, pe.direccion
            FROM proceso p 
            LEFT JOIN persona pe ON pe.id = p.id_cliente
            ORDER BY p.fecha_entrada DESC";
    $st = $pdo->prepare($sql);
    $st->execute();
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    $events = [];
    foreach($rows as $r){
        $events[] = [
            'id' => (int)$r['id'],
            'resourceId' => (int)$r['id_habitacion'],
            'start' => str_replace(' ', 'T', $r['fecha_entrada']),
            'end' => str_replace(' ', 'T', $r['fecha_salida']),
            'title' => (!empty($r['nombre']) ? $r['nombre'] : 'Reserva'),
            'documento' => isset($r['documento']) ? $r['documento'] : null,
            'direccion' => isset($r['direccion']) ? $r['direccion'] : null,
            'observacion' => '',
            'estado' => (string)$r['estado']
        ];
    }
    echo json_encode($events);
}catch(Exception $e){
    echo json_encode([]);
}

?>
