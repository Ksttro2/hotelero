<?php

if(isset($_POST["nombre"])){
	$categoria = new CategoriaData();
	$categoria->nombre = $_POST["nombre"];

	if(isset($_FILES["imagen"])){
		$imagen = new Upload($_FILES["imagen"]);
		if($imagen->uploaded){
			$imagen->Process("img/categoria/");
			if($imagen->processed){
				$categoria->imagen = $imagen->file_dst_name;
			}
		}
	}

	$categoria->add();
	Core::redir("./index.php?view=categoria");
}

?>