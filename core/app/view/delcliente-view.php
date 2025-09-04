<?php
// Eliminar cliente (persona.tipo=1) con validaciones y feedback.

$status = "unknown";
$message = "";
$redirect = "./index.php?view=cliente";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    $status = "no_id";
    $message = "Solicitud inválida: falta el ID.";
} else {
    $id = (int)$_GET["id"];
    $cli = PersonaData::getById($id);
    if (!$cli || !isset($cli->id)) {
        $status = "not_found";
        $message = "El cliente no existe.";
    } else {
        // Verificar referencias: procesos, ventas, contactos, cliente_proceso
        $refs = 0;
        // proceso.id_cliente
        $q1 = Executor::doit("SELECT COUNT(*) c FROM proceso WHERE id_cliente=".$id);
        if ($q1 && $q1[0]) { $r = $q1[0]->fetch_array(); $refs += (int)$r['c']; }
        // venta.id_proveedor (se usa como cliente natural en ventas)
        $q2 = Executor::doit("SELECT COUNT(*) c FROM venta WHERE id_proveedor=".$id);
        if ($q2 && $q2[0]) { $r = $q2[0]->fetch_array(); $refs += (int)$r['c']; }
        // contacto.id_persona
        $q3 = Executor::doit("SELECT COUNT(*) c FROM contacto WHERE id_persona=".$id);
        if ($q3 && $q3[0]) { $r = $q3[0]->fetch_array(); $refs += (int)$r['c']; }
        // cliente_proceso.id_cliente
        $q4 = Executor::doit("SELECT COUNT(*) c FROM cliente_proceso WHERE id_cliente=".$id);
        if ($q4 && $q4[0]) { $r = $q4[0]->fetch_array(); $refs += (int)$r['c']; }

        if ($refs > 0) {
            $status = "in_use";
            $message = "No se puede eliminar: el cliente tiene registros relacionados (".$refs.").";
        } else {
            $cli->del();
            $status = "deleted";
            $message = "Cliente eliminado correctamente.";
        }
    }
}
?>
<script>
  window.addEventListener('load', function () {
    var status = <?php echo json_encode($status); ?>;
    var message = <?php echo json_encode($message); ?>;
    var redirect = <?php echo json_encode($redirect); ?>;

    var opts = {icon: 'info', title: 'Aviso', text: message, confirmButtonText: 'Aceptar'};
    if (status === 'deleted') { opts.icon = 'success'; opts.title = 'Éxito'; }
    else if (status === 'in_use') { opts.icon = 'warning'; opts.title = 'No se puede eliminar'; }
    else if (status === 'not_found' || status === 'no_id') { opts.icon = 'error'; opts.title = 'Error'; }

    if (typeof Swal !== 'undefined' && Swal && Swal.fire) {
      Swal.fire(opts).then(function(){ window.location = redirect; });
    } else {
      alert(message || 'Operación realizada');
      window.location = redirect;
    }
  });
</script>

