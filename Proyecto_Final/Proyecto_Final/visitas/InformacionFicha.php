<!DOCTYPE html>
<?php
require_once "../modelos/modelo_municipio.php";
require_once "../modelos/modelo_lugarTuristico.php";

$municipio = new Municipio();
$lugarTuristico = new LugarTuristico();

if (isset($_GET["id_municipio"]) && isset($_GET["id_lugar"])) {
    $idMunicipio = $_GET["id_municipio"];
    $idLugar = $_GET["id_lugar"];

    try {
        // Obtener datos del municipio y del lugar turístico
        $datosMunicipio = $municipio->obtenerMunicipioPorId($idMunicipio);
        $datosLugarTuristico = $lugarTuristico->obtenerLugarPorId($idLugar);
    } catch (Exception $e) {
        echo "Hubo un problema al momento de cargar los datos.";
    }
} else {
    echo "Error 404: Página no encontrada.";
}
?>

<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página de Turismo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/infofic.css">
    <link rel="stylesheet" href="../assets/css/index.css">
</head>

<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html">
                <img src="../assets/img/img_fer/logotipo.png" alt="Logo" height="30">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto" id="der">
                    <li class="nav-item"><a class="nav-link" href="index.html" id="lie">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="mosaicoMunicipios.php" id="lie">Lugares Turisticos</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html#Historia" id="lie">Historia</a></li>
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

    <!-- Imagen o multimedia principal -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <img id="imge" src="../assets/img/imagenes_lugares/imagnes_fondo/<?= $datosLugarTuristico["imagen_fondo"] ?>" alt="">
                <p id="munnom" class="nom-mun">
                    <h1 id="municipo"><?= $datosMunicipio["nombre_municipio"] ?? "Municipio" ?></h1>
                    <h4 class="Municipiosss" id="nombre1"><?= $datosLugarTuristico["nombre_lugar"] ?? "Descripción" ?></h4>
                </p>
            </div>
        </div>
    </div>

    <!-- Zona de artículos -->
    <div class='container marketing tarjetas'>
        <hr class='featurette-divider'>

        <div class='row featurette'>
            <div class='col-md-6'>
                <h2 class='featurette'><span class='text-muted' id="titeee"><?= $datosLugarTuristico["nombre_lugar"] ?></span></h2>
                <p class='lead'><?= $datosLugarTuristico["descripcion_lugar"] ?></p>
            </div>
            <div class='col-md-6'>
                <img class='bd' src='../assets/img/imagenes_lugares/imagen_lugar/<?= $datosLugarTuristico["imagen_lug"] ?>' height='300px'>
            </div>
        </div>

        <hr class='featurette-divider'>

        <div class='row featurette'>
            <div class='col-md-6 order-md-2'>
                <h2 class='roadd'>Localización <span class='text-muted'>del destino</span></h2>
                <p class='lead'><?= $datosLugarTuristico["descripcion_llegada"] ?></p>
            </div>
            <div class='col-md-6 order-md-1'>
                <div id='mapa' class='mapa'>
                    <iframe
                        src='<?= $datosLugarTuristico["direccion"] ?>'
                        width='620' height='350' style='border:0;' allowfullscreen='' loading='lazy'
                        referrerpolicy='no-referrer-when-downgrade'></iframe>
                </div>
                <br>
            </div>
        </div>
    </div>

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

    <!-- JavaScript -->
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