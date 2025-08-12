<?php

	require_once "../resources/Connection.php";
	require_once "../php/user.php";
	header('Content-Type: application/json');
	
	$user = new User();
	
	if ($user->loggOutUser()) {

		// destruir sesión
		session_start();
		session_unset();
		session_destroy();

		// respuesta en JSON
		echo json_encode([
		  'success' => true,
		  'message' => 'Cerrando la sesión...',
		  'redirect' => '../loggin.php'
		]);
		
		exit;
		
	} else {
		
		echo 'Error';
		
	}
	
	