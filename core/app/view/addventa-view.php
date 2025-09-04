

<?php
if(Core::$debug_sql){ echo "<pre>[addventa] start POST=".htmlspecialchars(json_encode($_POST))."</pre>"; }
 $session_id= session_id(); 
$tmps = TmpData::getAllTemporal($session_id);
if(Core::$debug_sql){ echo "<pre>[addventa] tmps=".count($tmps)."</pre>"; }
if(count($tmps)>0){
 
$contador=0;
foreach($tmps as $te):

$entrada_producto=0; 
$entradas = ProcesoVentaData::getAllEntradas($te->id_producto);
if(count($entradas)>0){ 
	foreach($entradas as $entrada): $entrada_producto=$entrada->cantidad+$entrada_producto; 
	endforeach; 
}else{ $entrada_producto=0; }; 
 

$salida_producto=0; 
$salidas = ProcesoVentaData::getAllSalidas($te->id_producto);
if(count($salidas)>0){
	foreach($salidas as $salida): $salida_producto=$salida->cantidad+$salida_producto; 
		endforeach;
}else{ $salida_producto=0; };   


$producto = ProductoData::getById($te->id_producto);

$saldo=($producto->stock + $entrada_producto) - $salida_producto; 
 
if($te->cantidad_tmp>$saldo):
	$contador=$contador+1;
	print "<script>alert('Stock agotado para algunos productos.... ALERTA!!! $contador No se pudo realizar la venta');</script>";
	print "<script>window.location='index.php?view=cancelar_venta';</script>";
endif;


endforeach;                     

  


if(Core::$debug_sql){ echo "<pre>[addventa] contador=".$contador." hasPost=".(count($_POST)>0?1:0)."</pre>"; }
if(count($_POST)>0 and $contador=='0'){
    $cajas = CajaData::getAllAbierto();
    if(!$cajas){
        echo "<script>alert('Debe abrir caja antes de registrar una venta de productos'); window.location='index.php?view=apertura_caja';</script>";
        return;
    }
    if(Core::$debug_sql){ echo "<pre>[addventa] caja abierta=".(is_object($cajas)?$cajas->id:'NULL')."</pre>"; }
    $id_caja=$cajas->id;
 	
 	$total=0; 
 	$tmpes = TmpData::getAllTemporal($session_id); 
	foreach($tmpes as $p): 
		$total=($p->precio_tmp*$p->cantidad_tmp)+$total;
	endforeach;

 	
	if(isset($_POST['tipo_id_cliente']) and $_POST['tipo_id_cliente']=='1'){
    if(Core::$debug_sql){ echo "<pre>[addventa] tipo cliente=huesped</pre>"; }
    $venta = new VentaData();  
        $venta->id_tipo_comprobante= isset($_POST['id_tipo_comprobante'])? (int)$_POST['id_tipo_comprobante'] : 1;
        $venta->id_tipo_pago=1;
        $venta->total= $total;
        $venta->id_usuario = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : 0;
        $venta->id_caja = $id_caja;
		$v=$venta->addVentaHuesped();
 
 
 
	$tmps12 = TmpData::getAllTemporal($session_id);
	foreach($tmps12 as $p):  
		
		$procesoventa = new ProcesoVentaData(); 
		$procesoventa->id_producto=$p->id_producto; 
		$procesoventa->id_caja=$id_caja; 
		$procesoventa->id_operacion= isset($_POST['id_operacion']) ? (int)$_POST['id_operacion'] : 'NULL';
		$procesoventa->id_venta=$v[1];
		$procesoventa->cantidad=$p->cantidad_tmp;
		$procesoventa->precio=$p->precio_tmp; 
        $procesoventa->id_usuario = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : 0;
        if(isset($_POST['pagado']) && $_POST['pagado']==2){
        $procesoventa->fecha_creada="NULL"; 
        }  
        $procesoventa->add();
    endforeach;




  
	}else{
        if(Core::$debug_sql){ echo "<pre>[addventa] tipo cliente=natural</pre>"; }


		if(isset($_POST['nombre_cliente']) and $_POST['nombre_cliente']!=''){
		  $cliente = new PersonaData();
		  $cliente->nombre = $_POST["nombre_cliente"];
		  $s = $cliente->addClienteVenta();
		  $id_cliente=$s[1];
		}else{
			$id_cliente='NULL';
		}
 

        $venta = new VentaData();  
        $venta->id_tipo_comprobante= isset($_POST['id_tipo_comprobante'])? (int)$_POST['id_tipo_comprobante'] : 1;
        $venta->id_tipo_pago=1;
        $venta->total= $total; 
        $venta->id_proveedor=$id_cliente;
        $venta->id_usuario = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : 0;
        $venta->id_caja = $id_caja;
		$v=$venta->addVenta();

  

	$tmps = TmpData::getAllTemporal($session_id);
	foreach($tmps as $p): 
		 
		$procesoventa = new ProcesoVentaData();
		$procesoventa->id_producto=$p->id_producto; 
        $procesoventa->id_operacion='NULL';
		$procesoventa->id_venta=$v[1];
		$procesoventa->cantidad=$p->cantidad_tmp;
		$procesoventa->precio=$p->precio_tmp; 
        $procesoventa->id_usuario = isset($_SESSION["user_id"]) ? (int)$_SESSION["user_id"] : 0;
        $procesoventa->id_caja = $id_caja;
        if(isset($_POST['pagado']) && $_POST['pagado']==2){
        $procesoventa->fecha_creada="NULL"; 
        }  
        $procesoventa->add();
    endforeach;

	}


	
	$dels = TmpData::getAllTemporal($session_id);
	foreach($dels as $del):
		$eliminar = TmpData::getById($del->id_tmp);
		$eliminar->del();
	endforeach;

?>
<script type="text/javascript">
    // Venta guardada, enviar a imprimir en térmica
    alert("La venta de productos se ha procesado satisfactoriamente");
</script>
<?php 
// Redirigir a impresión ESC/POS con el ID de la venta creada
print "<script>window.location='index.php?view=imprimir_factura_venta&id=".$v[1]."';</script>";

}

// Si hay productos en temporal pero no se envió el formulario, evitar pantalla en blanco
else{
?>
<script type="text/javascript">
    alert("Formulario incompleto. Vuelva a intentar desde Proceso de venta.");
</script>
<?php 
print "<script>window.location='index.php?view=venta';</script>";

}


}else{ ?>
	<script type="text/javascript">
	alert("Alerta!! No se agregó ningún producto");
</script>
<?php 
print "<script>window.location='index.php?view=venta';</script>";

}
?>
