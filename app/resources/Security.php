<?php
	//$user_started = $_SESSION["verify"];
	//if($user_started == null || $user_started = '' || $user_started != "YES"){
	//	header ("location: ../");
	//	die();
	//}
	
	$c = new Connection();
	$connect = $c -> Connect();
	$result = $connect -> query("SELECT * FROM users WHERE session_active = 1 ");
	$session_validator = mysqli_num_rows($result);
	if ($session_validator == 0) {
		header ("location: ../loggin.php?STY=SI");
		die();
	}