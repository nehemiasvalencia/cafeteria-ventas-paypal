<?php
$url;

if (isset($_SESSION['usuario'])) {
    if ($_SESSION['nivel']=="Admin") {
        $url= URL. "Inicio";
       
    }
    else if($_SESSION['nivel']== 'usuario'){
        $url= URL . "Cliente";
     
    }
    
}
else{
    $url = URL."Normal";
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error 404 - Página no encontrada</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        .error-page {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            text-align: center;
            padding: 100px 20px; /* Reduce el padding en pantallas pequeñas */
            min-height: 75vh; /* Se adapta a la altura de la pantalla */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .error-page h1 {
            color: #333;
            font-size: 3em; /* Usa unidades relativas para adaptarse al tamaño de la pantalla */
            margin-bottom: 20px;
        }

        .error-page p {
            color: #666;
            font-size: 1.2em;
        }

        .error-page a {
            text-decoration: none;
            color: #007BFF;
            font-weight: bold;
        }

        .error-page a:hover {
            text-decoration: underline;
        }

        .error-page .error-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: inline-block;
            max-width: 600px; /* Limita el ancho máximo del contenedor */
            width: 100%; /* Hace que el contenedor sea flexible */
            box-sizing: border-box; /* Incluye padding en el cálculo del ancho */
        }

        /* Media Queries para dispositivos móviles */
        @media (max-width: 768px) {
            .error-page h1 {
                font-size: 2.5em;
            }

            .error-page p {
                font-size: 1em;
            }

            .error-page {
                padding: 50px 15px; /* Ajusta el padding en pantallas más pequeñas */
            }
        }

        @media (max-width: 480px) {
            .error-page h1 {
                font-size: 2em;
            }

            .error-page p {
                font-size: 0.9em;
            }

            .error-page {
                padding: 30px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-container">
            <h1>Error 404</h1>
            <p>Lo sentimos, la página que estás buscando no existe.</p>
            <p>Por favor, verifica la URL o vuelve a la <a href="<?php echo $url;?>">página principal</a>.</p>
        </div>
    </div>
</body>
</html>
