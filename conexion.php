<?php

	function conexion(){

	$host = "host=dpg-d2nmbm24d50c73b4vhg0-a";
	$port = "port=5432";
	$dbname = "dbname=examplenube2";
	$user = "user=examplenube2_user";
	$password = "password=H6cessrsGMkaRpqmdDUZOouOtjaSjI2e";

	$db = pg_connect("$host $port $dbname $user $password");

	return $db;
}
?>