<?php 
	require("resources/Connection.php");
	require_once "resources/security.php"; 
	session_start();
	require_once "php/user.php"; 
?>

<!DOCTYPE html>
<html lang="es">
	<head>
	  <meta charset="UTF-8" />
	  <meta name="viewport" content="width=device-width, initial-scale=1" />
	  <title>Menú</title>
	  <link rel="stylesheet" href="../assets/css/menu.css">
	  <link rel="stylesheet" href="../assets/css/app.css">
	</head>
	<body>
	  <!-- Header -->
	  <header>
	  
		<div class="icon-btn" id="notifIcon">
		  <i data-feather="bell"></i>
		  <span class="notif-count" id="notifCount">5</span>
		  <div class="dropdown" id="notifDropdown">
			<p>🔔 Nueva solicitud de amistad</p>
			<p>📧 Tienes un nuevo mensaje</p>
			<p>✅ Tu perfil fue actualizado</p>
			<p>🛒 Compra confirmada</p>
			<p>📅 Evento programado mañana</p>
		  </div>
		</div>

		<div class="icon-btn" id="userIcon"><i data-feather="user"></i>
			<div class="dropdown" id="userDropdown">
				<a href="#"><p>Configurar</p></a>
				
			</div>
		</div>
		
		<a href="#" id="logoutBtn" >Cerrar sessión</a>
		
		<div class="icon-btn" id="gearIcon"><i data-feather="loader"></i>
			
		</div>
		
	  </header>
	 
	  <!-- Menú lateral izquierdo -->
	  <aside class="sidebar" id="sidebar">
		  <button class="toggle-sidebar" id="toggleSidebar"><i data-feather="menu"></i></button>
		  <div><img class="logo" src="../assets/media/default.png" /></div>
		  <center><strong>Usuario</strong></center><br><br>
		  <nav>
			<a href="#">Inicio</a>
			<a href="#">Perfil</a>
			<a href="#">Configuración</a>
		  </nav>
		  <div class="footer_rights">
			<p>JuanpaSystems 1.0</P>
		  </div>
	  </aside>

	  <!-- Contenido principal -->
	  <main>
		<h1 class="mb-4" >Bienvenido al sitio</h1>
		<p>Este es un ejemplo de un sitio web con menú lateral izquierdo colapsable, notificaciones y usuario.</p>
		
		<div class="container">
  <div class="row">
    <div class="col-sm-12 col-md-6 mb-3">
      <input type="text" class="form-control" placeholder="Nombre">
    </div>
    <div class="col-sm-12 col-md-6 mb-3">
      <input type="email" class="form-control" placeholder="Correo">
    </div>
    <div class="col-sm-12 mb-3">
      <input type="submit" value="Enviar" class="btn btn-primary">
      <button type="button" class="btn btn-success">Aceptar</button>
      <button type="button" class="btn btn-danger">Eliminar</button>
      <button type="button" class="btn btn-warning">Advertencia</button>
      <button type="button" class="btn btn-info">Info</button>
      <button type="button" class="btn btn-dark">Oscuro</button>
    </div>
  </div>
</div>

		
	  </main>
	  
	  <div id="toast" class="toast"></div>

	  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	  <script src="https://unpkg.com/feather-icons"></script>
		<script>
		  $(document).ready(function () {

				//$('#logoutBtn').on('click', function () {
				$( "body" ).delegate( "#logoutBtn", "click", function() {
				  $.post('php/logg_out.php', function (response) {
					if (response.success) {
					  showToast(response.message, 'success');
					  setTimeout(() => {
						window.location.href = response.redirect;
					  }, 2000);
					} else {
					  showToast("Error al cerrar sesión", "error");
					}
				  }, 'json');
				});
				
				function showToast(message, type) {
				  const toast = $('#toast');
				  toast.text(message).removeClass().addClass(`toast ${type} show`);
				  setTimeout(() => {
					toast.removeClass('show');
				  }, 2500);
				}
		
			// Iniciador iconos
			feather.replace();
		  
			// Toggle sidebar
			$('#toggleSidebar').on('click', function () {
			  $('#sidebar').toggleClass('collapsed show');
			  const isCollapsed = $('#sidebar').hasClass('collapsed') && !$('#sidebar').hasClass('show');
			});

			// Dropdowns
			$('#notifIcon').on('click', function (e) {
			  $('#notifDropdown').toggle();
			  $('#userDropdown').hide();
			  e.stopPropagation();
			});

			$('#userIcon').on('click', function (e) {
			  $('#userDropdown').toggle();
			  $('#notifDropdown').hide();
			  e.stopPropagation();
			});

			$(document).on('click', function (e) {
			  if (!$(e.target).closest('#notifIcon').length) $('#notifDropdown').hide();
			  if (!$(e.target).closest('#userIcon').length) $('#userDropdown').hide();
			});
			
			$(document).on('click', function (e) {
			  if (!$(e.target).closest('#notifIcon').length) $('#notifDropdown').hide();
			  if (!$(e.target).closest('#userIcon').length) $('#userDropdown').hide();

			  // Cerrar sidebar si está en modo móvil
			  if ($(window).width() <= 768) {
				const isSidebarOpen = $('#sidebar').hasClass('show');
				if (isSidebarOpen && !$(e.target).closest('#sidebar, #toggleSidebar').length) {
				  $('#sidebar').removeClass('show');
				}
			  }
			});
			
		  });
		</script>
		
	</body>
	
</html>
