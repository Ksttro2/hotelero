<?php


$categoria = CategoriaData::getById($_GET["id"]);
$categoria->del();

$dels = ProcesoData::getProcesoCategoria($_GET['id']);
	foreach($dels as $del):
		$eliminar = ProcesoData::getById($del->id);
		$eliminar->del();
	endforeach;

Core::redir("./index.php?view=categoria");
?>