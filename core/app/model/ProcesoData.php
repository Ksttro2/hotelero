<?php
class ProcesoData {
	public static $tablename = "proceso";


	public function __construct(){
		$this->dinero_dejado = ""; 
		$this->fecha_entrada = "";
		$this->fecha_salida = "";
		$this->cant_personas = "";
		 
		$this->fecha_creada = "NOW()";
	}
	public function ProcesoData(){ $this->__construct(); }

	public function getHabitacion(){ return HabitacionData::getById($this->id_habitacion);}
	public function getTarifaHabitacion(){ return TarifaHabitacionData::getById($this->id_tarifa);}
	public function getCliente(){ return PersonaData::getById($this->id_cliente);}
	public function getUsuario(){ return UserData::getById($this->id_usuario);}

    public function addIngreso(){
        if (!isset($this->id_caja) || $this->id_caja === '' || $this->id_caja === null) {
            if (class_exists('CajaData')) { $c = CajaData::getAllAbierto(); if($c){ $this->id_caja = $c->id; } }
        }
        $sql = "insert into proceso (id_habitacion,id_tarifa,id_cliente,precio,cant_noche,dinero_dejado,id_tipo_pago,fecha_entrada,fecha_salida,id_usuario,cant_personas,id_caja,fecha_creada,cantidad,pagado) ";
        $fecha = ($this->fecha_creada && trim($this->fecha_creada) !== "") ? $this->fecha_creada : "NOW()";
        $sql .= "values ($this->id_habitacion,$this->id_tarifa,\"$this->id_cliente\",\"$this->precio\",\"$this->cant_noche\",\"$this->dinero_dejado\",1,\"$this->fecha_entrada\",\"$this->fecha_salida\",$this->id_usuario,\"$this->cant_personas\",$this->id_caja,$fecha,$this->cantidad,$this->pagado)";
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

	public function updateHabitacionTarifa(){
		$sql = "update ".self::$tablename." set id_habitacion=$this->id_habitacion,id_tarifa=$this->id_tarifa,precio=\"$this->precio\"  where id=$this->id";
		Executor::doit($sql);
	} 

    public function updateSalida(){
        $set = [];
        if (isset($this->total)) { $set[] = "total=\"$this->total\""; }
        if (isset($this->id_tipo_pago)) { $set[] = "id_tipo_pago=$this->id_tipo_pago"; }
        if (isset($this->fecha_salida) && $this->fecha_salida !== "") { $set[] = "fecha_salida=\"$this->fecha_salida\""; }
        $set[] = "estado=1";
        $sql = "update ".self::$tablename." set ".implode(',', $set)." where id=$this->id";
        Executor::doit($sql);
    }

    // Marca el proceso como pagado y/o asigna caja al momento del cobro
    public function updatePagoCaja(){
        $set = [];
        if (isset($this->pagado)) { $set[] = "pagado=$this->pagado"; }
        if (isset($this->id_caja)) { $set[] = "id_caja=$this->id_caja"; }
        if (!empty($set)) {
            $sql = "update ".self::$tablename." set ".implode(',', $set)." where id=$this->id";
            Executor::doit($sql);
        }
    }

    public function updateEstado(){
        $sql = "update ".self::$tablename." set estado=\"$this->estado\" where id=$this->id";
        Executor::doit($sql);
    }

    public function updateFromReserva(){
        $sets = [];
        if(isset($this->id_habitacion)) { $sets[] = "id_habitacion=$this->id_habitacion"; }
        if(isset($this->id_tarifa)) { $sets[] = "id_tarifa=$this->id_tarifa"; }
        if(isset($this->precio)) { $sets[] = "precio=\"$this->precio\""; }
        if(isset($this->cant_noche)) { $sets[] = "cant_noche=\"$this->cant_noche\""; }
        if(isset($this->cant_personas)) { $sets[] = "cant_personas=\"$this->cant_personas\""; }
        if(isset($this->fecha_salida) && $this->fecha_salida!=='') { $sets[] = "fecha_salida=\"$this->fecha_salida\""; }
        if(isset($this->id_usuario)) { $sets[] = "id_usuario=$this->id_usuario"; }
        if(isset($this->id_caja)) { $sets[] = "id_caja=$this->id_caja"; }
        $sets[] = "estado=0"; // activo
        $sql = "update ".self::$tablename." set ".implode(',', $sets)." where id=$this->id";
        Executor::doit($sql);
    }
	

	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new ProcesoData());

	}

	public static function getByRecepcion($id){
		$sql = "select * from ".self::$tablename." where id_habitacion=$id and estado=0";
		$query = Executor::doit($sql);
		return Model::one($query[0],new ProcesoData());

	}


	public static function getAll(){
		$sql = "select * from ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());
	}


	public static function getLike($q){
		$sql = "select * from ".self::$tablename." where id_habitacion like '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	}

	public static function getProceso(){
		$sql = "select * from ".self::$tablename." where estado=0";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	} 

	public static function getProcesoHabitacion($id_habitacion){
		$sql = "select * from ".self::$tablename." where id_habitacion=$id_habitacion";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	} 

	public static function getProcesoCliente($q){
		$sql = "select * from ".self::$tablename." where estado=0 and id_cliente=$q ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData()); 

	}

	public static function getReporteDiario($hoy){
		$sql = "select * from ".self::$tablename." where (date(fecha_entrada) = \"$hoy\" or date(fecha_salida) = \"$hoy\") and pagado=1 ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	}

	public static function getReporteDiarioUser($hoy,$user){
		$sql = "select * from ".self::$tablename." where (date(fecha_entrada) = \"$hoy\" or date(fecha_salida) = \"$hoy\") and id_usuario=$user and pagado=1 ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	}

    public static function getIngresoCaja($id_caja){
        // Ingresos por hospedaje cobrados (pagado=1)
        $sql = "select * from ".self::$tablename." where id_caja=$id_caja and pagado=1";
        $query = Executor::doit($sql);
        return Model::many($query[0],new ProcesoData());
    }

    public static function getReservasAbonadasCaja($id_caja){
        // Abonos de reservas registrados en esta caja (independiente del estado actual)
        $sql = "select * from ".self::$tablename." where id_caja=$id_caja and dinero_dejado>0";
        $query = Executor::doit($sql);
        return Model::many($query[0],new ProcesoData());
    }

	public static function getIngresoRangoFechas($start,$end){
		$sql = "select * from ".self::$tablename." where  date(fecha_entrada) >= \"$start\" and date(fecha_entrada) <= \"$end\" and pagado=1  ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());
	}


	

	public static function getReporteMensualUser($anio,$mes,$user){
		$sql = "select * from ".self::$tablename." where ( year(fecha_entrada) = $anio or year(fecha_salida) = $anio) and (month(fecha_entrada) = $mes or month(fecha_salida) = $mes) and id_usuario=$user ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	}

	public static function getReporteMensual($anio,$mes){
		$sql = "select * from ".self::$tablename." where ( year(fecha_entrada) = $anio or year(fecha_salida) = $anio) and (month(fecha_entrada) = $mes or month(fecha_salida) = $mes)  ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	}

	public static function getReporteMensual11($dia,$mes){
		$sql = "select * from ".self::$tablename." where day(fecha_entrada) = \"$dia\"  and month(fecha_entrada) = \"$mes\" ";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ProcesoData());

	}

	



} 

?>
