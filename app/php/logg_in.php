<?php
	require_once "../resources/Connection.php";
	require_once "../php/user.php";
	require_once "../resources/MD5.php";
	
	header('Content-Type: application/json');
	
	$name = $_POST["username"];
	$pass = $_POST["password"];
	
	$pass_En = SED :: encryption($pass);
	
	$user = new User();
	$data = array($name, $pass_En);
	
	if($user -> loggUser($data) == 1){
		
		echo json_encode(['success' => true, 'redirect' => 'app/menu.php']);
		
	}else{
		
		echo json_encode([
			'success' => false, 
			'message' => 'Datos incorrectos', 
			'type' => 'error'
		]);
		
	}