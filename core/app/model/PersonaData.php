<?php
class PersonaData {
	public static $tablename = "persona";

	public $id;
	public $tipo_documento;
	public $documento;
	public $nombre;
	public $razon_social;
	public $giro;
	public $direccion;
	public $fecha_nac;
	public $fecha_creada;
	public $nacionalidad;
	public $estado_civil;
	public $ocupacion;
	public $medio_transporte;
	public $destino;
	public $motivo;

	public function __construct(){
		$this->tipo_documento = "";
		$this->documento = "";
		$this->nombre = "";
		$this->razon_social = "";
		$this->giro = "";
		$this->direccion = "";
		$this->fecha_nac = "";
		$this->fecha_creada = "NOW()";
		$this->nacionalidad = "";
		$this->estado_civil = "";
		$this->ocupacion = "";
		$this->medio_transporte = "";
		$this->destino = "";
		$this->motivo = "";
	} 

	public function getTipoDocumento(){ return TipoDocumentoData::getById($this->tipo_documento);}

	public function addCliente(){
		$sql = "insert into persona (tipo_documento,documento,giro,nombre,fecha_nac,direccion,tipo,fecha_creada) ";
		$sql .= "value ($this->tipo_documento,\"$this->documento\",\"$this->giro\",\"$this->nombre\",\"$this->fecha_nac\",\"$this->direccion\",1,$this->fecha_creada)";
		return Executor::doit($sql);
	}

       

	public function add(){
		$sql = "INSERT INTO ".self::$tablename." (
			tipo_documento, documento, giro, nombre, fecha_nac, razon_social, direccion, tipo, fecha_creada, nacionalidad, estado_civil, ocupacion, medio_transporte, destino, motivo, vip, limite, contador
		) VALUES (
			'".addslashes($this->tipo_documento)."',
			'".addslashes($this->documento)."',
			'".addslashes($this->giro)."',
			'".addslashes($this->nombre)."',
			'".addslashes($this->fecha_nac)."',
			'".addslashes($this->razon_social)."',
			'".addslashes($this->direccion)."',
			'".addslashes($this->tipo)."',
			NOW(),
			'".addslashes($this->nacionalidad)."',
			'".addslashes($this->estado_civil)."',
			'".addslashes($this->ocupacion)."',
			'".addslashes($this->medio_transporte)."',
			'".addslashes($this->destino)."',
			'".addslashes($this->motivo)."',
			0, 0, 0
		)";
		Executor::doit($sql);
		return array(null, Executor::lastInsertId());
	}

	public function add001(){
		$sql = "insert into persona (tipo_documento,documento,nombre,direccion,tipo,fecha_creada) ";
		$sql .= "value ($this->tipo_documento,\"$this->documento\",\"$this->nombre\",\"$this->direccion\",1,$this->fecha_creada)";
		return Executor::doit($sql);
	}

	public function addClienteVenta(){
		$sql = "insert into persona (nombre,tipo,fecha_creada) ";
		$sql .= "value (\"$this->nombre\",3,$this->fecha_creada)";
		return Executor::doit($sql);
	}

	public function addProveedor(){
		$sql = "insert into persona (tipo_documento,documento,nombre,direccion,tipo,fecha_creada) ";
		$sql .= "value ($this->tipo_documento,\"$this->documento\",\"$this->nombre\",\"$this->direccion\",2,$this->fecha_creada)";
		return Executor::doit($sql); 
	}

	public static function delById($id){ 
		$sql = "delete from ".self::$tablename." where id=$id";
		Executor::doit($sql);
	}
	public function del(){
		$sql = "delete from ".self::$tablename." where id=$this->id";
		Executor::doit($sql);
	}

// partiendo de que ya tenemos creado un objecto PersonaData previamente utilizamos el contexto
	public function update(){
		$sql = "update ".self::$tablename." set nombre=\"$this->nombre\",descripcion=\"$this->descripcion\",id_categoria=$this->id_categoria where id=$this->id";
		Executor::doit($sql); 
	}

	public function updateVip(){
		$sql = "update ".self::$tablename." set vip=$this->vip,limite=$this->limite where id=$this->id";
		Executor::doit($sql); 
	}

	public function updateContador(){
		$sql = "update ".self::$tablename." set contador=$this->contador where id=$this->id";
		Executor::doit($sql); 
	}

	public function updatecliente(){
		$sql = "update ".self::$tablename." set tipo_documento=$this->tipo_documento,documento=\"$this->documento\",giro=\"$this->giro\",nombre=\"$this->nombre\",razon_social=\"$this->razon_social\",fecha_nac=\"$this->fecha_nac\",direccion=\"$this->direccion\" where id=$this->id";
		Executor::doit($sql);
	}

	public function updateProveedor(){
		$sql = "update ".self::$tablename." set tipo_documento=$this->tipo_documento,documento=\"$this->documento\",nombre=\"$this->nombre\",razon_social=\"$this->razon_social\",fecha_nac=\"$this->fecha_nac\",direccion=\"$this->direccion\" where id=$this->id";
		Executor::doit($sql);
	}

	

	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new PersonaData());

	}


	public static function getAll(){
		$sql = "select * from ".self::$tablename." where tipo=1 ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonaData());
	}
 
	public static function getProveedor(){
		$sql = "select * from ".self::$tablename." where tipo=2 ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonaData());
	}
 

	public static function getLike($q){
		$sql = "select * from ".self::$tablename." where nombre like '%$q%' or documento like '%$q%'";
		$query = Executor::doit($sql);
		return Model::one($query[0],new PersonaData());

	}

	public static function getLikeDni($documento){
		$sql = "select * from ".self::$tablename." where documento=\"$documento\" ";
		$query = Executor::doit($sql);
		return Model::one($query[0],new PersonaData());

	}

}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente = new PersonaData();
    $cliente->tipo_documento = $_POST["tipo_documento"];
    $cliente->documento = $_POST["documento"];
    $cliente->giro = $_POST["giro"];
    $cliente->nombre = $_POST["nombre"];
    $cliente->fecha_nac = $_POST["fecha_nac"];
    $cliente->razon_social = $_POST["razon_social"];
    $cliente->direccion = $_POST["direccion"];
    $cliente->tipo = 1;
    $cliente->nacionalidad = $_POST["nacionalidad"] ?? "";
    $cliente->estado_civil = $_POST["estado_civil"] ?? "";
    $cliente->ocupacion = $_POST["ocupacion"] ?? "";
    $cliente->medio_transporte = $_POST["medio_transporte"] ?? "";
    $cliente->destino = $_POST["destino"] ?? "";
    $cliente->motivo = $_POST["motivo"] ?? "";
    $s = $cliente->add();
}
?>
<form method="post">
    <input type="text" name="tipo_documento" placeholder="Tipo de Documento">
    <input type="text" name="documento" placeholder="Documento">
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="text" name="razon_social" placeholder="Razón Social">
    <input type="text" name="giro" placeholder="Giro">
    <input type="text" name="direccion" placeholder="Dirección">
    <input type="date" name="fecha_nac" placeholder="Fecha de Nacimiento">
    <input type="text" name="nacionalidad" placeholder="Nacionalidad">
    <input type="text" name="estado_civil" placeholder="Estado Civil">
    <input type="text" name="ocupacion" placeholder="Ocupación">
    <input type="text" name="medio_transporte" placeholder="Medio de Transporte">
    <input type="text" name="destino" placeholder="Destino">
    <input type="text" name="motivo" placeholder="Motivo">
    <button type="submit">Agregar Persona</button>
</form>
<?php
echo "<pre>";
print_r($_POST);
echo "</pre>";
?>