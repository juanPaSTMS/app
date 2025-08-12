<?php
	define('METHOD','AES-256-CBC');
	define('SECRET_KEY','$DEFAULTAPP@2025');
	define('SECRET_IV','89068');
	
	class SED {
		
		public static function encryption($string){
			$output=FALSE;
			$key=hash('sha256', SECRET_KEY);
			$iv=substr(hash('sha256', SECRET_IV), 0, 16);
			$output=openssl_encrypt($string, METHOD, $key, 0, $iv);
			$output=base64_encode($output);
			//echo to make ejm
			return $output;
		}
		
		public static function decryption($string){
			$key=hash('sha256', SECRET_KEY);
			$iv=substr(hash('sha256', SECRET_IV), 0, 16);
			$output=openssl_decrypt(base64_decode($string), METHOD, $key, 0, $iv);
			//echo to make ejm
			return $output;
		}
	}