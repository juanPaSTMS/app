<!DOCTYPE html>
<html lang="es">

	<head>
	  <meta charset="UTF-8" />
	  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	  <title>Login</title>
	  <link rel="stylesheet" href="assets/css/loggin.css">
	</head>
	
	<body>
		<div class="login-container">
			<img src="assets/media/default.png" />
			<h2>Iniciar sesión</h2>
			<form id="loginForm">
				<input type="text" name="username" id="username" placeholder="Usuario" />
				<input type="password" name="password" id="password" placeholder="Clave" />
				<button type="submit" >Entrar</button>
			</form>
			<p>Versión 1.0</p>
		</div>

		<div id="toast" class="toast"></div>

		<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
		
		<script>
	  
			$(document).ready(function () {
				
				function showToast(message, type) {
					
					const $toast = $("#toast");
					
					$toast.text(message).attr("class", `toast ${type} show`);

					setTimeout(() => {
						
						$toast.removeClass("show");
						
					}, 3000);
				}

				const location = window.location.href;

				if (location.includes("STY=SI")) {
					
				  showToast("No puedes acceder así", "error");
				  
				}
				
				$("#loginForm").submit(function (e) {
					
					e.preventDefault();

					const formData = {
						
					  username: $("#username").val(),
					  password: $("#password").val()
					  
					};

					$.ajax({
					  type: "POST",
					  url: "app/php/logg_in.php",
					  data: formData,
					  dataType: "json",
					  success: function (response) {
						if (response.success) {
						  window.location.href = response.redirect;
						} else {
						  showToast(response.message, response.type);
						}
					  },
					  error: function () {
						showToast("Error del servidor. Intenta más tarde.", "error");
					  }
					});
				});
				
			});
			
		</script>
	  
	</body>
	
</html>