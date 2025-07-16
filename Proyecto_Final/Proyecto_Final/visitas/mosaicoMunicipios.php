<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página de Turismo</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/mosaico.css">
    <link rel="stylesheet" href="../assets/css/index.css">
</head>
<?php 
require "../config/conexion.php";
$query = "select * from lugar_turistico";
$resultado = mysqli_query($conexion,$query);
?>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="../assets/img/img_fer/logotipo.png" alt="Logo" height="30">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html" id="lie">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mosaicoMunicipios.php" id="lie">Lugares Turisticos</a>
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

    <!-- Mosaic Section -->
    <div class="grid-container">
        <?php 
         foreach($resultado as $row) {
        ?>
        <!-- Cada imagen con el nombre del municipio -->
        <div class="grid-item"><img src="../assets/img/imagenes_lugares/<?php echo $row['imagen'] ?>" alt="Imagen 1"><a
                href="InformacionFicha.php?id_municipio=<?php echo $row['id_municipio'] ?>&& id_lugar=<?php echo $row['id_lugar']?>">
                <h3><?php echo $row['nombre_lugar'] ?></h3>
            </a></div>
            <?php }?>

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
            <p>&copy; 2024-2050 Ichiba, Inc. &middot; <a href="#" class="link-footer">Privacy</a> &middot; <a href="#"
                    class="link-footer">Terms</a></p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <<script>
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