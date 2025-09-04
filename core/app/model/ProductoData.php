<?php
class ProductoData {
    public static $tablename = "producto";

    // PHP 8 constructor
    public function __construct(){
        $this->codigo = ""; 
        $this->nombre = "";
        $this->marca = "";
        $this->presentacion = "";
        $this->descripcion = "";
        $this->precio_compra = "";
        $this->precio_venta = "";
        $this->stock = 0;
        $this->id_proveedor = 0;
        $this->fecha_creada = "NOW()";
    }
    // Backward compatibility for very old PHP (no-op in PHP 8)
    public function ProductoData(){ $this->__construct(); }

	public function getProveedor(){ return PersonaData::getById($this->id_proveedor);}

    public function add(){
        $fecha = ($this->fecha_creada && trim($this->fecha_creada) !== "") ? $this->fecha_creada : "NOW()";
        $sql = "insert into producto (codigo,nombre,marca,presentacion,descripcion,precio_compra,precio_venta,stock,id_proveedor,fecha_creada) ";
        $sql .= "values (\"$this->codigo\",\"$this->nombre\",\"$this->marca\",\"$this->presentacion\",\"$this->descripcion\",\"$this->precio_compra\",\"$this->precio_venta\",\"$this->stock\",\"$this->id_proveedor\",$fecha)";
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
		$sql = "update ".self::$tablename." set codigo=\"$this->codigo\",nombre=\"$this->nombre\",marca=\"$this->marca\",presentacion=\"$this->presentacion\",descripcion=\"$this->descripcion\",precio_compra=\"$this->precio_compra\",precio_venta=\"$this->precio_venta\" where id=$this->id";
		Executor::doit($sql);
	}

	

	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new ProductoData());

	}


	public static function getAll(){
		$sql = "select * from ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProductoData());
	}


	public static function getLike($q){
		$sql = "select * from ".self::$tablename." where nombre like '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProductoData());

	}


}

?>
