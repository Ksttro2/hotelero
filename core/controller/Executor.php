<?php

class Executor {

	public static function doit($sql){
		$con = Database::getCon();
		if(Core::$debug_sql){
			print "<pre>".$sql."</pre>";
		}
		$res = $con->query($sql);
		if(!$res){
			if(Core::$debug_sql){
				print "<pre>MySQL error: ".$con->error."</pre>";
			}
			$logDir = __DIR__ . '/../../logs';
			if (!is_dir($logDir)) { @mkdir($logDir, 0777, true); }
			$line = date('Y-m-d H:i:s') . "\t" . $con->error . "\t" . $sql . "\n";
			@file_put_contents($logDir . '/sql_errors.log', $line, FILE_APPEND);
		}
		return array($res,$con->insert_id);
	}
}
?>
