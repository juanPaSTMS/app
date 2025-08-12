<?php	
	
Class myTyme{
	
	//Fecha
	
	function setTime(){
		ini_set('date.timezone','America/Bogota');
		$fecha = date('Y-m-d');
		return $fecha;
	}

	//Hora actual 24hrs
	
	function setHour(){
		ini_set('date.timezone','America/Bogota');
		$hora = date('H:i:s');
		return $hora;
	}
	
}