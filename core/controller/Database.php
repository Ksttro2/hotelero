<?php


class Database {
	public static $db;
	public static $con;
	    public function __construct(){
        $this->user="root";$this->pass="Colombia2024-pw";$this->host="localhost";$this->ddbb="hotel";
    } 


	function connect(){
		$con = @new mysqli($this->host,$this->user,$this->pass,$this->ddbb);
		if ($con instanceof mysqli && $con->connect_error) {
			// Fallback for common XAMPP setup: try empty password for root
			if ($this->user === 'root' && $this->pass !== '') {
				$con2 = @new mysqli($this->host, $this->user, '', $this->ddbb);
				if (!($con2 instanceof mysqli && $con2->connect_error)) {
					// update in-memory password so subsequent calls reuse working creds
					$this->pass = '';
					$con = $con2;
				}
			}
		}
		if ($con instanceof mysqli && !$con->connect_error) {
			$con->query("set sql_mode=''");
		}
		return $con;
	}

	function connect1(){
		$db = new PDO("mysql:host=$this->host;",$this->user,$this->pass);
		$db->exec("use `$this->ddbb`");
		return $db;	
	} 

	public static function getCon(){
		if(self::$con==null && self::$db==null){
			self::$db = new Database();
			self::$con = self::$db->connect();
		}
		return self::$con;
	}

	
}





?>
