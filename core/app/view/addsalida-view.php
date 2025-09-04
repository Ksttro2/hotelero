<?php

if(count($_POST)>0){

    $id_ope=$_POST['id_operacion'];
    $cajas = CajaData::getAllAbierto(); 
    if(!$cajas){
        echo "<script>alert('Debe abrir caja para realizar el checkout/cobro'); window.location='index.php?view=apertura_caja';</script>";
        return;
    }
    $id_caja=$cajas->id;

	$proceso = ProcesoData::getById($_POST["id_operacion"]);
	// Total final mostrado en la vista viene en el campo 'total'
	if (isset($_POST['total']) && $_POST['total'] !== '') {
	    $proceso->total = $_POST['total'];
	} else if (isset($_POST['numero2'])) {
	    // compatibilidad: cargo por salir tarde
	    $proceso->total = $_POST['numero2'];
	}
    if (isset($_POST['id_tipo_pago'])) {
        $proceso->id_tipo_pago = $_POST['id_tipo_pago'];
    }
	$proceso->updateSalida();  

	$habitacion = HabitacionData::getById($_POST["id_habitacion"]);
	$habitacion->estado = 3;
	$habitacion->updateEstado(); 


    $productos = ProcesoVentaData::getByAll($_POST['id_operacion']);
    if(count($productos)>0){           
    foreach($productos as $producto):
        if($producto->fecha_creada!=NULL){ 
            // ya pagado
        }else{ 
            $venta = ProcesoVentaData::getById($producto->id);
            $venta->fecha_creada = $_POST['fecha_salida'];
            // asegurar caja asignada
            if($venta->id_caja==NULL || $venta->id_caja==='' ){ $venta->id_caja = $id_caja; }
            $venta->updateFecha();
        }
    endforeach;  
            

    }else{ 
           

    };

// Actualizar fecha de salida y total de extras (subtotal + cargo tardanza)
if (isset($_POST['fecha_salida'])) { $proceso->fecha_salida = $_POST['fecha_salida']; }
$subtotal = isset($_POST['subtotal']) ? floatval($_POST['subtotal']) : 0;
$cargo_tarde = isset($_POST['numero2']) ? floatval($_POST['numero2']) : 0;
$proceso->total = $subtotal + $cargo_tarde;
$proceso->updateSalida();

// Marcar como pagado y asegurar que se asocie a la caja abierta
$proceso->pagado = 1;
$proceso->id = $_POST['id_operacion'];
if($cajas){ $proceso->id_caja = $id_caja; }
$proceso->updatePagoCaja();

// Redirigir al comprobante solicitado
if(isset($_POST['boleta'])){ 
  print "<script>window.location='index.php?view=imprimir_boleta&id=$id_ope';</script>";
} else if(isset($_POST['factura'])){ 
  print "<script>window.location='index.php?view=imprimir_factura&id=$id_ope';</script>";
} else if(isset($_POST['ticket'])){ 
  // Enviar directo a impresora tÃ©rmica ESC/POS (XP-80C)
  print "<script>window.location='index.php?action=print_ticket_escpos&id=$id_ope';</script>";
}



}

?>


