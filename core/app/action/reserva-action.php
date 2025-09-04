<?php
header('Content-Type: application/json');

$base = new Database();
$pdo = $base->connect1();

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'leer';

function hasColumn($pdo, $table, $column){
    try{
        $st = $pdo->prepare("SHOW COLUMNS FROM `$table` LIKE :c");
        $st->execute([':c'=>$column]);
        return (bool)$st->fetch(PDO::FETCH_ASSOC);
    }catch(Exception $e){ return false; }
}

function normalize_dt($s){
    if(!is_string($s)) return false;
    $s = trim(str_replace('T',' ', $s));
    if($s === '' || $s === '*' || $s === '* *') return false;
    if(!preg_match('/^\d{4}-\d{2}-\d{2}( \d{2}:\d{2}(:\d{2})?)?$/', $s)) return false;
    if(strlen($s) === 10) $s .= ' 00:00:00';
    if(strlen($s) === 16) $s .= ':00';
    return $s;
}

switch ($accion) {
    case 'agregar':
        // Buscar o crear cliente por documento
        $cli = PersonaData::getLikeDni($_POST['documento']);
        if ($cli) {
            $id_cliente = $cli->id;
        } else {
            $cliente = new PersonaData();
            $cliente->tipo_documento = 1;
            $cliente->documento = $_POST['documento'];
            $cliente->nombre = $_POST['nombre'];
            $cliente->direccion = ($_POST['direccion'] !== '') ? $_POST['direccion'] : 'NULL';
            $s = $cliente->add001();
            $id_cliente = $s[1];
        }

        // Pago
        $estado_pago = isset($_POST['estado_pago']) ? $_POST['estado_pago'] : 'pendiente';
        $monto_pago = isset($_POST['monto_pago']) ? floatval($_POST['monto_pago']) : 0;
        $pagado = ($estado_pago === 'pagado') ? 1 : 0;
        $dinero_dejado = ($estado_pago === 'abonado' || $estado_pago === 'pagado') ? $monto_pago : 0;

        $id_caja = null;
        if ($dinero_dejado > 0 || $pagado == 1) {
            $caja = CajaData::getAllAbierto();
            if ($caja) { $id_caja = $caja->id; }
        }

        $startN = normalize_dt(isset($_POST['start'])?$_POST['start']:'');
        $endN   = normalize_dt(isset($_POST['end'])?$_POST['end']:'');
        if(!$startN || !$endN){ echo json_encode(['ok'=>false,'error'=>'Fecha/hora inválidas']); break; }
        $params = [
            'id_habitacion' => $_POST['id_habitacion'],
            'start' => $startN,
            'end' => $endN,
            'id_usuario' => (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null),
            'id_caja' => $id_caja,
            'dinero_dejado' => $dinero_dejado,
            'pagado' => $pagado
        ];
        if(hasColumn($pdo,'proceso','observacion')){
            $sql = "INSERT INTO proceso (id_habitacion,id_cliente,dinero_dejado,id_tipo_pago,fecha_entrada,fecha_salida,total,id_usuario,cant_personas,id_caja,estado,fecha_creada,observacion,pagado)
                    VALUES (:id_habitacion,$id_cliente,:dinero_dejado,1,:start,:end,0,:id_usuario,1,:id_caja,3,NOW(),:observacion,:pagado)";
            $params['observacion'] = $_POST['observacion'];
        }else{
            $sql = "INSERT INTO proceso (id_habitacion,id_cliente,dinero_dejado,id_tipo_pago,fecha_entrada,fecha_salida,total,id_usuario,cant_personas,id_caja,estado,fecha_creada,pagado)
                    VALUES (:id_habitacion,$id_cliente,:dinero_dejado,1,:start,:end,0,:id_usuario,1,:id_caja,3,NOW(),:pagado)";
        }
        $st = $pdo->prepare($sql);
        $ok = $st->execute($params);
        echo json_encode(['ok'=>$ok, 'id'=>$ok ? $pdo->lastInsertId() : null]);
        break;

    case 'agregarDefault':
        $st = $pdo->prepare("INSERT INTO events(title,color,textColor,start,end) VALUES(:title,:description,:textColor,:start,:end)");
        $ok = $st->execute([
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'textColor' => $_POST['textColor'],
            'start' => $_POST['start'].' 06:00:00',
            'end' => $_POST['end'].' 23:30:00'
        ]);
        echo json_encode($ok);
        break;

    case 'addstatic':
        $st = $pdo->prepare("INSERT INTO static(s_title,s_color,s_textcolor) VALUES(:s_title,:s_color,:s_textcolor)");
        $ok = $st->execute([
            's_title' => $_POST['s_title'],
            's_color' => $_POST['s_color'],
            's_textcolor' => $_POST['s_textcolor']
        ]);
        echo json_encode($ok);
        break;

    case 'eliminar':
        $ok = false;
        if (isset($_POST['id'])) {
            $st = $pdo->prepare("DELETE FROM proceso WHERE id=:id");
            $ok = $st->execute(['id' => $_POST['id']]);
        }
        echo json_encode($ok);
        break;

    case 'buscar':
        $doc = isset($_POST['documento']) ? trim($_POST['documento']) : '';
        $id_hab = isset($_POST['id_habitacion']) ? intval($_POST['id_habitacion']) : 0;
        if ($doc === '') { echo json_encode(['ok'=>false,'error'=>'Documento requerido']); break; }
        $persona = PersonaData::getLikeDni($doc);
        if (!$persona) { echo json_encode(['ok'=>false,'error'=>'Cliente no encontrado']); break; }
        $reserva = null;
        if ($id_hab > 0) {
            $st = $pdo->prepare("SELECT * FROM proceso WHERE estado=3 AND id_cliente=:cli AND id_habitacion=:hab ORDER BY fecha_entrada DESC LIMIT 1");
            $st->execute([':cli'=>$persona->id, ':hab'=>$id_hab]);
            $reserva = $st->fetch(PDO::FETCH_ASSOC);
        }
        if (!$reserva) {
            $st = $pdo->prepare("SELECT * FROM proceso WHERE estado=3 AND id_cliente=:cli ORDER BY fecha_entrada DESC LIMIT 1");
            $st->execute([':cli'=>$persona->id]);
            $reserva = $st->fetch(PDO::FETCH_ASSOC);
        }
        if (!$reserva) { echo json_encode(['ok'=>false,'error'=>'Reserva no encontrada']); break; }
        echo json_encode([
            'ok'=>true,
            'reserva'=>[
                'id'=>$reserva['id'],
                'fecha_entrada'=>$reserva['fecha_entrada'],
                'fecha_salida'=>$reserva['fecha_salida'],
                'dinero_dejado'=>$reserva['dinero_dejado'],
                'pagado'=>$reserva['pagado'],
                'observacion'=>(isset($reserva['observacion'])?$reserva['observacion']:'')
            ],
            'cliente'=>[
                'id'=>$persona->id,
                'documento'=>$doc,
                'nombre'=>$persona->nombre,
                'direccion'=>$persona->direccion,
                'email'=>$persona->giro,
                'telefono'=>$persona->estado_civil
            ]
        ]);
        break;

    case 'actualizar':
        try {
            $st = $pdo->prepare("UPDATE proceso SET id_habitacion=:id_habitacion,fecha_entrada=:start,fecha_salida=:end,observacion=:observacion WHERE id=:id");
            $ok = $st->execute([
                'id' => $_POST['id'],
                'id_habitacion' => $_POST['id_habitacion'],
                'start' => $_POST['start'],
                'observacion' => $_POST['observacion'],
                'end' => $_POST['end']
            ]);
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), '42S22') !== false || stripos($e->getMessage(), 'Unknown column') !== false) {
                $st = $pdo->prepare("UPDATE proceso SET id_habitacion=:id_habitacion,fecha_entrada=:start,fecha_salida=:end WHERE id=:id");
                $ok = $st->execute([
                    'id' => $_POST['id'],
                    'id_habitacion' => $_POST['id_habitacion'],
                    'start' => $_POST['start'],
                    'end' => $_POST['end']
                ]);
            } else {
                throw $e;
            }
        }
        echo json_encode($ok);
        break;

    case 'tomar':
        $doc = isset($_POST['documento']) ? trim($_POST['documento']) : '';
        $id_hab = isset($_POST['id_habitacion']) ? intval($_POST['id_habitacion']) : 0;
        if ($doc === '' || $id_hab <= 0) { echo json_encode(['ok'=>false,'error'=>'Datos incompletos']); break; }
        $persona = PersonaData::getLikeDni($doc);
        if (!$persona) { echo json_encode(['ok'=>false,'error'=>'Cliente no encontrado']); break; }
        $sql = "SELECT * FROM proceso WHERE estado=3 AND id_cliente=:cli AND id_habitacion=:hab ORDER BY fecha_entrada ASC LIMIT 1";
        $st = $pdo->prepare($sql);
        $st->execute([':cli'=>$persona->id, ':hab'=>$id_hab]);
        $reserva = $st->fetch(PDO::FETCH_ASSOC);
        if (!$reserva) { echo json_encode(['ok'=>false,'error'=>'Reserva no encontrada']); break; }

        $proc = ProcesoData::getById($reserva['id']);
        if ($proc) {
            $now = date('Y-m-d H:i:s');
            if (strtotime($proc->fecha_entrada) > time()) {
                $proc->fecha_entrada = $now;
            }
            $proc->estado = 0; // activo
            $proc->updateEstado();
            $hab = HabitacionData::getById($id_hab);
            if ($hab) { $hab->estado = 2; $hab->updateEstado(); }
            echo json_encode(['ok'=>true,'id_proceso'=>$proc->id]);
        } else {
            echo json_encode(['ok'=>false,'error'=>'No se pudo activar la reserva']);
        }
        break;

    default:
        // Lista de recursos (habitaciones) para FullCalendar Scheduler
        $st = $pdo->prepare("SELECT id, nombre AS title FROM habitacion");
        $st->execute();
        $rows = $st->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($rows);
        break;
}

?>


