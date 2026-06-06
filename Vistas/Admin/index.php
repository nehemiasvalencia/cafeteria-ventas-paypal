<!doctype html>
<html lang="en">

<head>
    <title>INICIO</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="<?php echo URL;?>CSS/menuadmin.css" rel="stylesheet" />
    <link href="<?php echo URL;?>CSS/navfoto.css" rel="stylesheet" />
    <link href="<?php echo URL;?>CSS/desingtableimpri.css" rel="stylesheet" />
    <link href="<?php echo URL;?>CSS/impridetalle.css" rel="stylesheet" />
    <link href="<?php echo URL;?>CSS/impri.css" media="print" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>


</head>

<body class="sb-nav-fixed">
    <header>
        <?php
            require_once("menu.php");
        ?>
    </header>
    <main>

    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Libraries -->


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>
    <script src="<?php echo URL;?>JS/menuadmin.js"></script>



    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"
        crossorigin="anonymous"></script>
    <script src="<?php echo URL;?>JS/datatables-simples-demo.js"></script>
    <script src="<?php echo URL;?>JS/img.js"></script>
    <script src="<?php echo URL; ?>JS/telefono.js"></script>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const messageModal = document.getElementById('messageModal');
        if (messageModal) {
            messageModal.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const nombre = button.getAttribute('data-nombre');
                const comentario = button.getAttribute('data-comentario');

                const idInput = messageModal.querySelector('#id');
                const nombreInput = messageModal.querySelector('#nombre');
                const comentarioInput = messageModal.querySelector('#comentario');

                idInput.value = id;
                nombreInput.value = nombre;
                comentarioInput.value = comentario;
            });
        }
    });
    </script>



</body>

</html>