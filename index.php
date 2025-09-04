<?php
/**
* @author php
**/

define("ROOT", dirname(__FILE__));

$debug= false; // modo de prueba desactivado
if($debug){
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
}

include "core/autoload.php";

ob_start();
session_start(); 
Core::$root="";

// si quieres que se muestre las consultas SQL habilita la siguiente linea
Core::$debug_sql = false;

$lb = new Lb();
$lb->start();

?>
