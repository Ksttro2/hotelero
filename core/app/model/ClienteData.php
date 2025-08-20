<?php
class ClienteData {
	public static $tablename = "cliente";

    public $id;
    public $nombres;
    public $apellidos;
    public $direccion;
    public $email;
    public $telefono;
    public $usuario;
    public $password;

	public function __construct(){
		$this->nombres = ""; 
		$this->apellidos = "";
		$this->direccion = "";
		$this->email = "";
		$this->telefono = "";
		$this->usuario = "";
		$this->password = ""; 
	} 

	public function add(){
		$sql = "INSERT INTO ".self::$tablename." (nombres, apellidos, direccion, email, telefono, usuario, password) VALUES ('".addslashes($this->nombres)."', '".addslashes($this->apellidos)."', '".addslashes($this->direccion)."', '".addslashes($this->email)."', '".addslashes($this->telefono)."', '".addslashes($this->usuario)."', '".addslashes($this->password)."')";
		Executor::doit($sql);
		return array(null, Executor::lastInsertId());
	}

	public static function delById($id){
		$sql = "delete from ".self::$tablename." where id=$id";
		Executor::doit($sql);
	}
	public function del(){
		$sql = "delete from ".self::$tablename." where id=$this->id";
		Executor::doit($sql);
	}

// partiendo de que ya tenemos creado un objecto ClienteData previamente utilizamos el contexto
	public function update(){
		$sql = "update ".self::$tablename." set nombres=\"$this->nombres\",apellidos=\"$this->apellidos\",direccion=\"$this->direccion\",email=\"$this->email\",telefono=\"$this->telefono\",usuario=\"$this->usuario\" where id=$this->id";
		Executor::doit($sql);
	}

	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new ClienteData());

	}


	public static function getAll(){
		$sql = "select * from ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0],new ClienteData());
	}

	
	public static function getLike($q){
		$sql = "select * from ".self::$tablename." where nombres like '%$q%' or apellidos like '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ClienteData());

	}


}

?>