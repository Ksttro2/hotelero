<?php
class CategoriaData {
	public static $tablename = "categoria";

	public $id;
	public $nombre;
	public $imagen;
	public $fecha_creada;

	// ✅ Constructor moderno
	public function __construct(){
		$this->nombre = "";
		$this->imagen = "";
		$this->fecha_creada = "NOW()";
	}

	public function add(){
		$sql = "INSERT INTO ".self::$tablename." (nombre, imagen, fecha_creada) VALUES ('".addslashes($this->nombre)."', '".addslashes($this->imagen)."', NOW())";
		Executor::doit($sql);
	}

	public static function delById($id){
		$sql = "DELETE FROM ".self::$tablename." WHERE id=".(int)$id;
		Executor::doit($sql);
	}

	public function del(){
		$sql = "DELETE FROM ".self::$tablename." WHERE id=".(int)$this->id;
		Executor::doit($sql);
	}

	public function update(){
		$sql = "UPDATE ".self::$tablename." SET nombre='".addslashes($this->nombre)."' WHERE id=".(int)$this->id;
		Executor::doit($sql);
	}

	public function update_image(){
		$sql = "UPDATE ".self::$tablename." SET imagen='".addslashes($this->imagen)."' WHERE id=".(int)$this->id;
		Executor::doit($sql);
	}

	public static function getById($id){
		$sql = "SELECT * FROM ".self::$tablename." WHERE id=".(int)$id;
		$query = Executor::doit($sql);
		return Model::one($query[0], new CategoriaData());
	}

	public static function getAll(){
		$sql = "SELECT * FROM ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0], new CategoriaData());
	}

	public static function getLike($q){
		$sql = "SELECT * FROM ".self::$tablename." WHERE nombre LIKE '%".addslashes($q)."%'";
		$query = Executor::doit($sql);
		return Model::many($query[0], new CategoriaData());
	}
}
?>
