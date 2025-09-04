<?php
// Eliminar categoría con feedback SweetAlert2.

$status = "unknown";
$message = "";
$redirect = "./index.php?view=categoria";

if (!isset($_GET["id"])) {
    $status = "no_id";
    $message = "Solicitud inválida: falta el ID.";
} else {
    $id = (int)$_GET["id"];
    $categoria = CategoriaData::getById($id);
    if (!$categoria || !isset($categoria->id)) {
        $status = "not_found";
        $message = "La categoría no existe.";
    } else {
        // Verificar si está en uso por alguna habitación
        $sql = "SELECT COUNT(*) AS c FROM habitacion WHERE id_categoria=".$id;
        $q = Executor::doit($sql);
        $row = $q[0] ? $q[0]->fetch_array() : ["c" => 0];
        $en_uso = isset($row["c"]) ? (int)$row["c"] : 0;

        if ($en_uso > 0) {
            $status = "in_use";
            $message = "No se puede eliminar: hay ".$en_uso." habitación(es) usando esta categoría.";
        } else {
            // Eliminar
            $categoria->del();
            $status = "deleted";
            $message = "Categoría eliminada correctamente.";
        }
    }
}
?>
<script>
  // Esperar a que cargue todo (incluye SweetAlert2 del layout)
  window.addEventListener('load', function () {
    var status = <?php echo json_encode($status); ?>;
    var message = <?php echo json_encode($message); ?>;
    var redirect = <?php echo json_encode($redirect); ?>;

    var opts = {icon: 'info', title: 'Aviso', text: message, confirmButtonText: 'Aceptar'};
    if (status === 'deleted') {
      opts.icon = 'success';
      opts.title = 'Éxito';
    } else if (status === 'in_use') {
      opts.icon = 'warning';
      opts.title = 'No se puede eliminar';
    } else if (status === 'not_found' || status === 'no_id') {
      opts.icon = 'error';
      opts.title = 'Error';
    }

    if (typeof Swal !== 'undefined' && Swal && Swal.fire) {
      Swal.fire(opts).then(function(){
        window.location = redirect;
      });
    } else {
      // Fallback simple si SweetAlert2 no está disponible
      alert(message || 'Operación completada');
      window.location = redirect;
    }
  });
</script>
