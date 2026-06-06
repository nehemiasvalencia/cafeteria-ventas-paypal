    <!doctype html>
    <html lang="en">

    <head>
        <title>Cafeteria Mazapan</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="<?php echo URL;?>JS/mensaguevisi.js"></script>
        <!-- Bootstrap CSS v5.2.1 -->
         <link rel="stylesheet" href="<?php echo URL;?>CSS/menuvisitante.css">
         <link rel="stylesheet" href="<?php echo URL;?>CSS/productosdesign.css">
         <link rel="stylesheet" href="<?php echo URL;?>CSS/search.css">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    </head>

    <body>
        <header>
            <?php
            require_once("menu.php");
            ?>
        </header>
        <main>
        <?php
        $url = isset($_GET["url"]) ? $_GET["url"] : null;

        if ($url != null) {
            $mostrar = new Contenido();
            require_once($mostrar->mostrar_contenido());
        }
        else{
            require_once("Vistas/Visitante/Productos/productos.php");
        }
        
        ?>


        </main>
        <footer>
        <p>&copy; 2024 Cafetería Mazapán. Todos los derechos reservados.</p>
        </footer>
        <!-- Bootstrap JavaScript Libraries -->

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
        </script>
    </body>

    </html>