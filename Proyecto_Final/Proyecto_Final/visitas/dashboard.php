<?php
session_start(); // Inicia la sesión

// Verifica sesión y rol de administrador
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol_usuario'] !== 'admin') {
    header('Location: index.html'); // Redirige al inicio si no es admin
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
    <title>Turismo - Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="../assets/css/user.css">
</head>

<body>
    <!-- SIDE BART------------------------------------------------- -->
    <div class="sidebar" id="sidebar">
        <button class="mt-4" id="collapse-button" onclick="toggleSidebar()">☰</button>
        <div class="logo">
            <a class="navbar-brand" href="index.html">
                <img src="../assets/img/img_fer/logotipo.png" alt="Logo" height="30">
            </a>
        </div>
        <div class="admin-title">
            <h3>Administrador</h3>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="#" onclick="showSection('inicioSection')" class="active"><i class="bi bi-house-fill"></i><span>Inicio</span></a></li>
                <li><a href="#" onclick="showSection('dashboardSection')"><i class="bi bi-speedometer"></i><span>Dashboard</span></a></li>
                <li><a href="#" onclick="showSection('destinosSection')"><i class="bi bi-geo-alt-fill"></i><span>Destinos</span></a></li>
                <li><a href="#" onclick="showSection('usuariosSection')"><i class="bi bi-people-fill"></i><span>Usuarios</span></a></li>
                <li><a href="index.html"><i class="bi bi-box-arrow-right"></i><span>Cerrar sesión</span></a></li>
            </ul>
        </nav>

        <!-- --------------------------------------------------------- -->
        <!-- FOTTER------------------------------------------------------ -->
        <div class="footer">
            © 2024 - 2025 Ichiban, Inc. Privacy Terms.
        </div>
    </div>
    <!-- --------------------------------------------------------------------------- -->
    <!-- MAIN CONTENT------------------------------------------------  -->
    <div class="main-content">
        <div class="top-bar">
            <div class="search-bar">
                <input type="text" placeholder="Buscar...">
                <i class="bi bi-search"></i>
            </div>
            <div class="user-menu">
                <i class="bi bi-bell"></i>
                <i class="bi bi-envelope"></i>
                <span><?php echo $_SESSION['nombre']; ?></span>
                <img src="../assets/img/img_fer/Dgo_puente-ojuela_GGmd-ok.webp" alt="User Avatar" class="user-avatar">
            </div>
        </div>

        <div id="dashboardSection" class="content-section active">
            <h1>Dashboard - Lugares Más Visitados</h1>
            <div class="chart-container">
                <canvas id="placesChart"></canvas>
            </div>
        </div>

        <div id='inicioSection' class="content-section">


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
                            <strong>
                                <h4 class="SubInfo">Nombre y Apellido:</h4>
                            </strong>
                        <h5 class="subInfo"><?php echo htmlspecialchars($nombre . " " . $apellido); ?></h5>
                        </p>
                        <p>
                            <strong>
                                <h4 class="SubInfo">Usuario:</h4>
                            </strong>
                        <h5 class="subInfo"><?php echo htmlspecialchars($nombre_usuario); ?></h5>
                        </p>
                        <p>
                            <strong>
                                <h4 class="SubInfo">Número de Teléfono:</h4>
                            </strong>
                        <h5 class="subInfo"><?php echo htmlspecialchars($numero_de_telefono); ?></h5>
                        </p>
                    </div>
                    <!-- Segunda columna -->
                    <div class="col-md-6">
                        <p>
                            <strong>
                                <h4 class="SubInfo">Email:</h4>
                            </strong>
                        <h5 class="subInfo"><?php echo htmlspecialchars($email); ?></h5>
                        </p>
                        <p>
                            <strong>
                                <h4 class="SubInfo">Contraseña:</h4>
                            </strong>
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
                    <a href="notificaciones.html">
                        <button class="boton-notificacion">
                            <p class="noti">Notificaciones</p>
                        </button>
                    </a>
                    <a href="logout.php">
                        <button class="boton-notificacion">
                            <p class="noti">Cerrar la sesión</p>
                        </button>
                    </a>

                </div>
            </div>
        </div>
        <!-- DESTINOS------------------------------------------------------------------- -->
        <div id="destinosSection" class="content-section">
            <h1>Destinos</h1>
            <table id="DestinosTable" border="0">
                <thead>
                    <tr>
                        <th>Lugar</th>
                        <th>Municipio</th>
                        <th>Nombre lugar</th>
                        <th>Decripcion Lugar</th>
                        <th>Direccion</th>
                        <th>Horarios</th>
                        <th>Costo entrada</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>

            </table>
            <br>
            <!-- Botón para abrir el modal de agregar destinos -->
            <button class="btn btn-success mb-3" id="agregarDestinoBtn" data-bs-toggle="modal" data-bs-target="#modalAgregarDestino">
                Agregar Destino
            </button>
        </div>

        <!-- Modal para agregar un nuevo destino -->
        <div class="modal fade" id="modalAgregarDestino" tabindex="-1" aria-labelledby="modalAgregarDestinoLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAgregarDestinoLabel">Agregar Nuevo Destino</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Formulario para agregar destinos -->
                        <form action="agregar_destino.php" method="POST" class="p-4 border rounded bg-light shadow">
                            <h3 class="text-center mb-4">Agregar Nuevo Destino</h3>

                            <!-- Campo: ID Municipio -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="id_municipio" placeholder="ID Municipio" required>
                            </div>

                            <!-- Campo: Nombre del Lugar -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nombre_lugar" placeholder="Nombre del Lugar" required>
                            </div>

                            <!-- Campo: Descripción del Lugar -->
                            <div class="mb-3">
                                <textarea class="form-control" name="descripcion_lugar" placeholder="Descripción del Lugar" required></textarea>
                            </div>

                            <!-- Campo: Dirección -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="direccion" placeholder="Dirección" required>
                            </div>

                            <!-- Campo: Horarios -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="horarios" placeholder="Horarios" required>
                            </div>

                            <!-- Campo: Costo de Entrada -->
                            <div class="mb-3">
                                <input type="number" class="form-control" name="costo_entrada" placeholder="Costo de Entrada" required>
                            </div>

                            <!-- Botón de Enviar -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Agregar Destino</button>
                            </div>

                            <!-- Script para enviar el formulario con AJAX -->
                            <script>
                                $(document).ready(function() {
                                    // Manejo del envío del formulario con AJAX
                                    $('form').submit(function(e) {
                                        e.preventDefault(); // Evita el comportamiento estándar del formulario

                                        // Recopilar datos del formulario
                                        var formData = $(this).serialize();

                                        // Enviar los datos al servidor
                                        $.ajax({
                                            type: 'POST',
                                            url: '../modelos/DestinoModel.php', // Cambia esta ruta según tu archivo PHP
                                            data: formData,
                                            dataType: 'json',
                                            success: function(response) {
                                                if (response.status == 'success') {
                                                    alert(response.message); // Mostrar mensaje de éxito

                                                    // Actualizar la tabla de destinos
                                                    var tableBody = $('#destinosTableBody');
                                                    tableBody.empty(); // Limpiar contenido previo

                                                    // Agregar filas dinámicamente
                                                    $.each(response.destinos, function(index, destino) {
                                                        var row = '<tr>';
                                                        row += '<td>' + destino.id_lugar + '</td>';
                                                        row += '<td>' + destino.id_municipio + '</td>';
                                                        row += '<td>' + destino.nombre_lugar + '</td>';
                                                        row += '<td>' + destino.descripcion_lugar + '</td>';
                                                        row += '<td>' + destino.direccion + '</td>';
                                                        row += '<td>' + destino.horarios + '</td>';
                                                        row += '<td>' + destino.costo_entrada + '</td>';
                                                        row += '<td><button onclick="eliminarDestino(' + destino.id_lugar + ')" class="btn-act">Eliminar</button></td>';
                                                        row += '</tr>';

                                                        tableBody.append(row); // Agregar fila a la tabla
                                                    });
                                                } else {
                                                    alert(response.message); // Mostrar mensaje de error
                                                }
                                            }
                                        });
                                    });
                                });
                            </script>

                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- MODAL EDITAR --------------------------------------------------------- -->
        <div id="modalEditar" style="display: none">
            <h2>Editar destino</h2>
            <form id="mostrarEditarDestino">
                ID_Lugar: <span id="editId"></span> <br>
                ID_municipio:<input type="text" id="editMuni"><br>
                Nombre_Lugar: <input type="text" id="editNombre"><br>
                descripcion del lugar: <input type="text" id="editDesc"><br>
                direccion: <input type="text" id="editDir"><br>
                horarios: <input type="text" id="editHorario"><br>
                costo: <input type="text" id="editCosto"><br>
                <button type="button" onclick="guardarEdicion()" >Guardar</button>
                <button type="button" onclick="cerrarModal()">Ocultar</button>

            </form>
        </div>
        <div id="modalEliminarDestino" style="display: none" class="modal-eliminar">
            <h2>Eliminar Destino</h2>
            <p>Desea eliminar el destino?</p>
            <form id="mostrarEliminardestino">
                ID: <span id="DelId"></span> <br>
                <button type="button" onclick="EliminarDestino()">confirma eliminar</button>
            </form>
        </div>

        <!-- Modal para agregar un nuevo usuario -->
        <div class="modal fade" id="modalAgregarUsuario" tabindex="-1" aria-labelledby="modalAgregarUsuarioLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalAgregarUsuarioLabel">Agregar Nuevo Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="agregar_usuario.php" method="POST" class="p-4 border rounded bg-light shadow">
                            <h3 class="text-center mb-4">Agregar Nuevo Usuario</h3>

                            <!-- Campo: Nombre -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nombre" placeholder="Nombre" required>
                            </div>

                            <!-- Campo: Apellido -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="apellido" placeholder="Apellido" required>
                            </div>

                            <!-- Campo: Nombre de Usuario -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nombre_usuario" placeholder="Nombre de Usuario" required>
                            </div>

                            <!-- Campo: Teléfono -->
                            <div class="mb-3">
                                <input type="text" class="form-control" name="numero_de_telefono" placeholder="Teléfono" required>
                            </div>

                            <!-- Campo: Correo Electrónico -->
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Correo Electrónico" required>
                            </div>

                            <!-- Campo: Contraseña -->
                            <div class="mb-3">
                                <input type="password" class="form-control" name="contrasena" placeholder="Contraseña" required>
                            </div>

                            <!-- Campo: Rol -->
                            <div class="mb-3">
                                <select class="form-control" name="rol_usuario" required>
                                    <option value="usuario">Usuario</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>


                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Agregar Usuario</button>
                            </div>

                            <!-- Botón de envío -->
                            <script>
                                $(document).ready(function() {
                                    // Función para manejar el envío del formulario con AJAX
                                    $('form').submit(function(e) {
                                        e.preventDefault(); // Prevenir el comportamiento predeterminado del formulario (recargar la página)

                                        // Recoger los datos del formulario
                                        var formData = $(this).serialize(); // Serializar los datos del formulario

                                        // Enviar los datos con AJAX
                                        $.ajax({
                                            type: 'POST',
                                            url: '../modelos/UsuarioModel.php', // Cambia esta ruta por la de tu archivo PHP
                                            data: formData,
                                            dataType: 'json',
                                            success: function(response) {
                                                if (response.status == 'success') {
                                                    // Mostrar el mensaje de éxito
                                                    alert(response.message);

                                                    // Actualizar la tabla de usuarios con la lista recibida
                                                    var tableBody = $('#usuariosTableBody');
                                                    tableBody.empty(); // Limpiar la tabla antes de agregar los nuevos datos

                                                    // Recorrer la lista de usuarios y agregar filas a la tabla
                                                    $.each(response.usuarios, function(index, usuario) {
                                                        var row = '<tr>';
                                                        row += '<td>' + usuario.id_usuario + '</td>';
                                                        row += '<td>' + usuario.nombre + '</td>';
                                                        row += '<td>' + usuario.apellido + '</td>';
                                                        row += '<td>' + usuario.nombre_usuario + '</td>';
                                                        row += '<td>' + usuario.numero_de_telefono + '</td>';
                                                        row += '<td>' + usuario.email + '</td>';
                                                        row += '<td>' + usuario.contrasena + '</td>';
                                                        row += '<td>' + usuario.rol_usuario + '</td>';
                                                        row += '<td><button onclick="eliminarUsuario(' + usuario.id_usuario + ')">Eliminar</button></td>';
                                                        row += '</tr>';

                                                        tableBody.append(row); // Agregar la fila a la tabla
                                                    });
                                                } else {
                                                    // Mostrar el mensaje de error
                                                    alert(response.message);
                                                }
                                            }
                                        });
                                    });
                                });
                            </script>

                        </form>

                    </div>
                </div>
            </div>
        </div>

        <div id="modalEliminarUsuario" style="display: none" class="modal-eliminar">
            <h2>Eliminar usuario</h2>
            <p>Desea eliminar el usuario?</p>
            <form id="mostrarEliminarusuario">
                ID: <span id="Delidusuario"></span> <br>
                <button type="button" onclick="Eliminarusuario()">confirma eliminar</button>
                <button type="button" onclick="cerrarModalUser()">Ocultar</button>
            </form>
        </div>

        <div id="usuariosSection" class="content-section">
            <h1>Usuarios</h1>
            <table id=usuarios>
                <thead>
                    <tr>
                        <th>id_usuario</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Nombre Usuario</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Contraseña</th>
                        <th>Rol Usario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="usuariosTableBody">
                    <!-- Table content will be dynamically populated -->
                </tbody>
            </table>
            <button class="btn btn-success mb-3" id="agregarUsuarioBtn" data-bs-toggle="modal" data-bs-target="#modalAgregarUsuario">
                Agregar Usuario
            </button>
        </div>

    </div>
    </div>

    <script>
        // Simulated data (replace with actual data from your database)
        const lugares = ['centro', 'mexiquillo', 'cascada el saltito', 'paseo viejo oeste', 'museo francisco villa'];
        const visitas = [60, 50, 40, 30, 20];

        // Chart configuration
        window.addEventListener('DOMContentLoaded', (event) => {
            const ctx = document.getElementById('placesChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: lugares,
                    datasets: [{
                        label: 'Número de Visitas',
                        data: visitas,
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });




        // funciones para el crud de destinos
        $(document).ready(function() {
            $.ajax({
                url: 'usuario.php',
                type: 'GET',
                success: function(response) {
                    $('#usuarios tbody').html(response);
                }
            });
        });

        function actualizarListausuarios() {
            $.ajax({
                url: 'usuario.php', // URL para cargar los datos de la tabla
                type: 'GET',
                success: function(response) {
                    // Verificar si la respuesta contiene filas de tabla
                    if (response.includes('<tr>')) {
                        $('#usuariosTableBody').html(response); // Insertar contenido en la tabla
                    } else {
                        alert('Error: No se pudieron cargar los usuarios. Verifica la sesión o el servidor.');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error en la solicitud: ' + error);
                }
            });
        }

        $(document).ready(function() {
            $.ajax({
                url: 'destinos.php',
                type: 'GET',
                success: function(response) {
                    $('#DestinosTable tbody').html(response);
                }
            });
        });

        function actualizarListaDestinos() {
            $.ajax({
                url: 'destinos.php',
                type: 'GET',
                success: function(response) {
                    $('#DestinosTable tbody').html(response);
                }
            });
        }

        function mostrarEditarDestino(id_lugar, id_municipio, nombre_lugar, descripcion_lugar, direccion, horarios, costo_entrada) {
            // Asignar valores a los campos del modal de edición
            document.getElementById('editId').innerText = id_lugar; // Mostrar el ID del lugar en el modal
            document.getElementById('editMuni').value = id_municipio; // Rellenar ID del municipio
            document.getElementById('editNombre').value = nombre_lugar; // Rellenar nombre del lugar
            document.getElementById('editDesc').value = descripcion_lugar; // Rellenar descripción del lugar
            document.getElementById('editDir').value = direccion; // Rellenar dirección
            document.getElementById('editHorario').value = horarios; // Rellenar horarios
            document.getElementById('editCosto').value = costo_entrada; // Rellenar costo de entrada

            // Mostrar el modal de edición
            document.getElementById('modalEditar').style.display = 'block';
        }

        function guardarEdicion() {
            // Obtener los valores actualizados desde el modal de edición
            var id_lugar = document.getElementById('editId').innerText;
            var id_municipio = document.getElementById('editMuni').value;
            var nombre_lugar = document.getElementById('editNombre').value;
            var descripcion_lugar = document.getElementById('editDesc').value;
            var direccion = document.getElementById('editDir').value;
            var horarios = document.getElementById('editHorario').value;
            var costo_entrada = document.getElementById('editCosto').value;

            // Enviar los datos mediante AJAX
            $.ajax({
                url: 'guardar_edicionDestinos.php', // Archivo PHP para guardar los cambios
                type: 'POST',
                data: {
                    id_lugar: id_lugar,
                    id_municipio: id_municipio,
                    nombre_lugar: nombre_lugar,
                    descripcion_lugar: descripcion_lugar,
                    direccion: direccion,
                    horarios: horarios,
                    costo_entrada: costo_entrada
                },
                success: function(response) {
                    alert('Los datos se actualizaron correctamente.');
                    document.getElementById('modalEditar').style.display = 'none'; // Ocultar el modal
                    actualizarListaDestinos(); // Actualizar la lista de destinos
                },
                error: function() {
                    alert('Hubo un error al guardar los datos. Intenta nuevamente.');
                }
            });
        }

        function mostrarEliminarDestino(id_lugar) {
            ocultarTodosLosModales();
            document.getElementById('DelId').innerText = id_lugar;
            document.getElementById('modalEliminarDestino').style.display = 'block';
        }

        function EliminarDestino() {
            var id_lugar = document.getElementById('DelId').innerText;
            $.ajax({
                url: 'eliminar_destino.php',
                type: 'POST',
                data: {
                    id_lugar
                },
                success: function(response) {
                    alert('Destino eliminado correctamente');
                    document.getElementById('modalEliminarDestino').style.display = 'none';
                    actualizarListaDestinos();
                }
            });
        }

        function mostrarEliminarUsuario(id_usuario) {
            ocultarTodosLosModales();
            document.getElementById('Delidusuario').innerText = id_usuario;
            document.getElementById('modalEliminarUsuario').style.display = 'block';
        }

        function Eliminarusuario() {
            var id_usuario = document.getElementById('Delidusuario').innerText;
            $.ajax({
                url: 'eliminar_usuario.php',
                type: 'POST',
                data: {
                    id_usuario
                },
                success: function(response) {
                    alert('usuario eliminado correctamente');
                    document.getElementById('modalEliminarUsuario').style.display = 'none';
                    actualizarListausuarios();
                }
            });
        }

        function ocultarTodosLosModales() {
            let modales = document.querySelectorAll('.modal-eliminar');
            modales.forEach(modal => {
                modal.style.display = 'none';
            });
        }

        // Function to show sections
        function showSection(sectionId) {
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => section.classList.remove('active'));
            document.getElementById(sectionId).classList.add('active');

            const navLinks = document.querySelectorAll('.nav-links a');
            navLinks.forEach(link => link.classList.remove('active'));
            event.currentTarget.classList.add('active');
        }

        // Function to toggle sidebar
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');
        }

        // Placeholder functions for CRUD operations
        function showAddDestinationForm() {
            alert('Formulario para agregar destino (implementar)');
        }

        function editDestino(id) {
            alert('Editar destino con ID: ' + id);
        }

        function deleteDestino(id) {
            alert('Eliminar destino con ID: ' + id);
        }

        function deleteUsuario(id) {
            alert('Eliminar usuario con ID: ' + id);
        }
        document.addEventListener('DOMContentLoaded', crearGrafica);
        // Llamar a la función para crear la gráfica cuando el DOM se haya cargado
        document.addEventListener('DOMContentLoaded', crearGrafica);
        async function crearGrafica() {
            // Obtener los datos desde el servidor PHP
            const respuesta = await fetch('datos.php');
            const datos = await respuesta.json();

            // Extraer nombres de lugares y cantidad de visitas de los datos proporcionados por PHP
            const etiquetas = datos.map(item => item.nombre_lugar);
            const valores = datos.map(item => item.cantidad_visitas);

        }

        function cerrarModal() {
            document.getElementById('modalEditar').style.display = 'none';
        }

        function cerrarModalUser() {
            document.getElementById('modalEliminarUsuario').style.display = 'none';
        }
        document.getElementById('guardarUsuarioBtn').addEventListener('click', function() {
            // Capturar datos del formulario
            const nombre = document.getElementById('nombre').value;
            const apellido = document.getElementById('apellido').value;
            const nombre_usuario = document.getElementById('nombre_usuario').value;
            const numero_de_telefono = document.getElementById('numero_de_telefono').value;
            const email = document.getElementById('email').value;
            const contrasena = document.getElementById('contrasena').value;
            const rol_usuario = document.getElementById('rol_usuario').value;

            // Validar campos
            if (!nombre || !apellido || !nombre_usuario || !numero_de_telefono || !email || !contrasena || !rol_usuario) {
                alert('Todos los campos son obligatorios.');
                return;
            }

            // Enviar datos mediante AJAX
            $.ajax({
                url: 'agregar_usuario.php',
                type: 'POST',
                data: {
                    nombre: nombre,
                    apellido: apellido,
                    nombre_usuario: nombre_usuario,
                    numero_de_telefono: numero_de_telefono,
                    email: email,
                    contrasena: contrasena,
                    rol_usuario: rol_usuario
                },
                success: function(response) {
                    alert(response); // Mostrar respuesta del servidor
                    $('#modalAgregarUsuario').modal('hide'); // Cerrar el modal
                    actualizarListaUsuarios(); // Actualizar la tabla de usuarios
                },
                error: function() {
                    alert('Hubo un error al agregar el usuario.');
                }
            });
        });
    </script>
</body>

</html>