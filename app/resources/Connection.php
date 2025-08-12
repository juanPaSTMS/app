<?php

	Class Connection{
	
		private $host = "localhost";			
		private $user = "root";
		private $password = "";
		private $name = "app";
	
		public function Connect(){
	
			$connect = mysqli_connect($this->host, $this->user, $this->password, $this->name);
			return $connect;
			
		}
		
	}

	$obj = new Connection();
	
	if($obj -> Connect()){
		
		// Establece la conexión
		
	}else{
		
		echo "Conexion fallida";
		
	}