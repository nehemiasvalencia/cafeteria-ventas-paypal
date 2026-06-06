<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafetería Mazapán</title>
    <link rel="stylesheet" href="<?php echo URL;?>CSS/menucliente.css">
    <link rel="stylesheet" href="<?php echo URL;?>CSS/productosdesign.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo URL;?>JS/actuperfil.js"></script>
    <link href="<?php echo URL;?>CSS/perfilcliente.css" rel="stylesheet" />
    <link rel="stylesheet" href="<?php echo URL;?>CSS/search.css">
    <link href="<?php echo URL;?>CSS/impri.css" media="print" rel="stylesheet" />
    <link href="<?php echo URL;?>CSS/impridetalle.css" rel="stylesheet" />

    <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />


</head>

<body>

    <header>
        <?php
        require_once("menu.php");
        ?>
    </header>

    <main>
        <?php
        $mostrar = new Contenido();
        require_once($mostrar->mostrar_contenido());
        ?>
    </main>

    <footer class="boton">
        <p>&copy; 2024 Cafetería Mazapán. Todos los derechos reservados.</p>
    </footer>

    <script src="<?php echo URL;?>JS/img.js"></script>
    <script src="<?php echo URL; ?>JS/ajaxcarrito.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $('.add-to-cart').data('user-id', "<?php echo $id; ?>");
    });
    </script>

<script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>

</body>

</html>

