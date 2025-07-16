<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VsitaDgo-Actividades</title>
  <!-- Enlace a Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/actividades.css">
  <link rel="stylesheet" href="../assets/css/index.css">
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
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.html#Actividades" id="lie">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mosaicoMunicipios.php" id="lie">Lugares Turísticos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.html#Historia" id="lie">Historia</a>
                </li>
                <li class="nav-item">
                    <form class="d-flex" id="search-form">
                        <input class="form-control me-2" type="text" id="search-input" placeholder="Buscar..." aria-label="Buscar">
                        <ul id="suggestions" class="list-group position-absolute"></ul>
                    </form>  
                </li>
                <li class="nav-item">
                    <a href="login.html" class="nav-link">
                        <img src="../assets/img/img_fer/user2.png" alt="user" height="20" id="user">
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Contenido de la página -->
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <img id="imge" src="../assets/img/media/actuvid.jpg" alt="Actividades" width="100%">
            <div id="munnom" class="nom-mun">
                <h1 id="titulo-1">Actividades inolvidables en <b>Durango</b></h1>
                <h4 id="sub-1">Estado de Durango.</h4>
            </div>
        </div>
    </div>
</div>

<br>

<?php
// Activa los mensajes de error para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../modelos/modelo_actividad.php";

// Instancia el modelo y obtiene los datos
$actividad = new Actividad();
$datosActividades = $actividad->listarActividades();

// Verifica si se obtuvieron datos y muéstralos
if ($datosActividades === null || empty($datosActividades)) { 
    echo "<div class='alert alert-danger'>No se encontraron actividades registradas.</div>";
} else { 
    // Asume que $datosActividades es un array de múltiples registros
    foreach ($datosActividades as $actividadItem) {
        ?>
        <div class="container">
            <div class="row featurette">
                <div class="col-md-6">
                    <h2 class="featurette"><?= htmlspecialchars($actividadItem["nombre_actividad"] ?? "Nombre no disponible") ?></h2>
                    <p class="lead">
                        <?= htmlspecialchars($actividadItem["descripcion_actividad"] ?? "Descripción no disponible") ?>
                    </p>
                    <?php if (!empty($actividadItem["link_lugar"])) { ?>
                        <p><a href="<?= htmlspecialchars($actividadItem["link_ubicacion"]) ?>" target="_blank" class="btn btn-primary">Saber más</a></p>
                    <?php } ?>
                </div>
                <div class="col-md-6">
                    <img class="bd" src="../assets/img/imagenes_lugares/Cards/Actividades/<?= htmlspecialchars($actividadItem["imagen"] ?? 'default.jpg') ?>" alt="Imagen de actividad" height="300px">
                </div>
            </div>
            <hr class="featurette-divider">
        </div>
        <?php
    }
}
?>

<!-- Footer -->
<footer class="pie_pagina">
    <div>
        <p>
            <a href="#" class="link-footer"><i class="bi bi-facebook">&nbsp;&nbsp;</i></a>
            <a href="#" class="link-footer"><i class="bi bi-instagram">&nbsp;&nbsp;</i></a>
            <a href="#" class="link-footer"><i class="bi bi-twitter">&nbsp;&nbsp;</i></a>
            <a href="#" class="link-footer">¡Síguenos!&nbsp;</a>
            <a href="contacto.html" class="link-footer">Contacto&nbsp;&nbsp;</a>
        </p>
        <p>&copy; 2024-2050 Ichiba, Inc. &middot; <a href="#" class="link-footer">Privacy</a> &middot; <a href="#" class="link-footer">Terms</a></p>
    </div>
</footer>

<!-- Enlace a Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('search-input').addEventListener('input', function() {
        const query = this.value.trim();
        const suggestions = document.getElementById('suggestions');
    
        if (query.length > 0) {
            fetch(`buscar_sugerencias.php?query=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    suggestions.innerHTML = '';
                    data.forEach(item => {
                        const li = document.createElement('li');
                        li.classList.add('list-group-item', 'list-group-item-action');
                        li.textContent = item.nombre_lugar;
                        li.dataset.idMunicipio = item.id_municipio;
                        li.dataset.idLugar = item.id_lugar;
                        suggestions.appendChild(li);
                    });
    
                    // Manejar clics en las sugerencias
                    Array.from(suggestions.children).forEach(li => {
                        li.addEventListener('click', function() {
                            const idMunicipio = this.dataset.idMunicipio;
                            const idLugar = this.dataset.idLugar;
                            window.location.href = `InformacionFicha.php?id_municipio=${idMunicipio}&id_lugar=${idLugar}`;
                        });
                    });
                });
        } else {
            suggestions.innerHTML = '';
        }
    });
    </script> 
</body>
</html>
