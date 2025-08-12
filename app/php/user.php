<?php
	class User{
	
		public function loggUser($data){
			
			$c = new Connection();
			$connect = $c -> Connect();
			$sql = $connect -> query("SELECT * FROM users WHERE user = '$data[0]' AND password = '$data[1]' ");
			$result = $sql -> num_rows;
			
			// Ajustar la sesión activa
			
			if ($result) {
				
				$connect -> query("UPDATE users SET session_active = 1 WHERE id = 1");
				
			}
			
			return $result;
			
		}
		
		public static function getUser(){
			
			echo "coco";
			
		}
		
		public function loggOutUser(){
			
			$c = new Connection();
			$connect = $c -> Connect();
			$result = $connect -> query("UPDATE users SET session_active = 0 where id = 1");
			
			// Ajustar la sesión activa
			
			if ($result) {
				
				return $result;
				
			}
			
			
		}
		
	}