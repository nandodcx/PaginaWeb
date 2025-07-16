<?php
session_start(); // Inicia la sesión

// Verifica sesión y rol de usuario
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'usuario') {
    header('Location: index.html');
    exit();
}

// Asignación de variables de sesión
$id_usuario = $_SESSION['id_usuario'];
$nombre = $_SESSION['nombre'];
$apellido = $_SESSION['apellido'];
$nombre_usuario = $_SESSION['nombre_usuario'];
$numero_de_telefono = $_SESSION['numero_de_telefono'];
$email = $_SESSION['email'];
$contrasena = $_SESSION['contrasena']; 
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VsitaDgo</title>
  <!-- Enlace a Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/usuario.css">
</head>
<body>

  <!-- Header -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <img src="../assets/img/img_fer/logotipo.png" alt="Logo" height="30"> 
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto" id="der">
                <li class="nav-item">
                    <a class="nav-link" href="index.html" id="lie">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mosaicoMunicipios.php" id="lie">Lugares Turisticos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#Historia" id="lie">Historia</a>
                </li>
                <li class="nav-item">
                    <form class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Buscar..." aria-label="Buscar">
                        <button class="btn btn-dark" type="submit"><i class="bi bi-search"></i></button>
                    </form>
                </li>
                <li class="nav-item">
                    <a href="login.html" class="nav-link">
                        <img src="../assets/img/img_fer/user2.png" alt="user" height="10" id="user">
                    </a>
                </li>
            </ul>
        </div>
    </div>
  </nav>

  <!-- Cuerpo principal -->
  <div class="container-fluid">
      <div class="row row-arriba">
          <!-- Columna de imagen -->
          <div class="col-md-3">
              <img class="usuario" src="../assets/img/img_fer/hospedaje.jpg" alt="">
          </div>
          <div class="col-md-9 row-16 row-arriba">
              <div id="text">
                  <h1 class="notifi"><?php echo htmlspecialchars($nombre_usuario); ?></h1>
                  <h2 class="notifi-1"><?php echo htmlspecialchars($email); ?></h2>
              </div>
          </div>
      </div>
  </div>
 <!-- Cuerpo principal -->
 <div class="container-fluid">
      <div class="row">
          <hr class="linea-div">
          <div class="col-md-8">
              <h3 class="tituloinf">Información Personal</h3>
          </div>
      </div>
      <div class="row" id="padre">
          <!-- Primera columna -->
          <div class="col-md-6">
              <p>
                  <strong><h4 class="SubInfo">Nombre y Apellido:</h4></strong>
                  <h5 class="subInfo"><?php echo htmlspecialchars($nombre . " " . $apellido); ?></h5>
              </p>
              <p>
                  <strong><h4 class="SubInfo">Usuario:</h4></strong>
                  <h5 class="subInfo"><?php echo htmlspecialchars($nombre_usuario); ?></h5>
              </p>
              <p>
                  <strong><h4 class="SubInfo">Número de Teléfono:</h4></strong>
                  <h5 class="subInfo"><?php echo htmlspecialchars($numero_de_telefono); ?></h5>
              </p>
          </div>
          <!-- Segunda columna -->
          <div class="col-md-6">
              <p>
                  <strong><h4 class="SubInfo">Email:</h4></strong>
                  <h5 class="subInfo"><?php echo htmlspecialchars($email); ?></h5>
              </p>
              <p>
                  <strong><h4 class="SubInfo">Contraseña:</h4></strong>
                  <h5 class="subInfo"><?php echo htmlspecialchars($contrasena); ?></h5>
              </p>
          </div>
      </div>
      <!-- Botón para mostrar el panel de edición -->
        <div class="row justify-content-right" id="botttob">
            <div class="col-md-6 text-right">
                <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#editarPanel" aria-expanded="false" aria-controls="editarPanel">Editar Información</button>
            </div>
        </div>

        <!-- Panel que se despliega con el formulario para editar información -->
        <div class="collapse" id="editarPanel">
            <h3 class="edittitule">Editar Información</h3>
            <div class="bod">
                <form id="editarFormulario" action="editar_informacion.php" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="EditarForm" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="EditarForm" id="apellido" name="apellido" value="<?php echo htmlspecialchars($apellido); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_usuario" class="form-label">Nombre de Usuario</label>
                        <input type="text" class="EditarForm" id="nombre_usuario" name="nombre_usuario" value="<?php echo htmlspecialchars($nombre_usuario); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="EditarForm" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="numero_de_telefono" class="form-label">Número de Teléfono</label>
                        <input type="tel" class="EditarForm" id="numero_de_telefono" name="numero_de_telefono" value="<?php echo htmlspecialchars($numero_de_telefono); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input type="contrasena" class="EditarForm" id="contrasena" name="contrasena" value="<?php echo htmlspecialchars($contrasena); ?>" required>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="guardar">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
  </div>





  <div class="row-4">
      <div class="col-md-12">
          <hr class="linea-div">
          <p class="apartado">
              <h3 class="tite">General</h3>
          </p>
          <!--
          <a href="notificaciones.html">
              <button class="boton-notificacion">
                  <p class="noti">Notificaciones</p>
              </button>
          </a>-->
          <a href="logout.php">
              <button class="boton-notificacion">
                  <p class="noti">Cerrar la sesión</p>
              </button>
          </a>
          <p class="apartado">
              <h3 class="tite">Ayuda</h3>
          </p>
          <a href="contacto.html">
              <button class="boton-notificacion">
                  <p class="noti">Ayuda y soporte</p>
              </button>
          </a>
          <a href="">
              <button class="boton-notificacion">
                  <p class="noti">Políticas de Privacidad</p>
              </button>
          </a>
      </div>
  </div>

  <!-- jQuery -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
  <!-- Bootstrap JavaScript -->
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

  <hr class="featurette-divider">
  <!-- Footer -->
  <footer class="pie_pagina">
    <div>
        <p>
            <a href="#" class="link-footer"><i class="bi bi-facebook">&nbsp;&nbsp;</i></a>
            <a href="#" class="link-footer"><i class="bi bi-instagram">&nbsp;&nbsp;</i></a>
            <a href="#" class="link-footer"><i class="bi bi-twitter">&nbsp;&nbsp;</i></a>
            <a href="#" class="link-footer">!Síguenos¡ &nbsp;</a>
            <a href="contacto.html" class="link-footer">Contacto&nbsp;&nbsp;</a>
        </p>
        <p>&copy; 2024-2050 Ichiba, Inc. &middot; <a href="#" class="link-footer">Privacy</a> &middot; <a href="#" class="link-footer">Terms</a></p>
    </div>
  </footer>

  <!-- Enlace a Bootstrap JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>
