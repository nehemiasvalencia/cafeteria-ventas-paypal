<?php 

$usuario = new Usuario();
$conexion = new conexion();
$ventas = new Venta();
$carrito = new carrito();
$controller_carrito = new ControllerCarrito();
$contoller_usuario = new controller_usuario();
$controller_ventas = new controller_ventas();

if (isset($_SESSION["usuario"])) {
    
    $correo = $_SESSION["usuario"];
}
$usuario->setEmail($correo);
$id;
$id2;
foreach ($contoller_usuario->findUsuariogmail($usuario) as $objusuario) {
    
    $id = $objusuario->getId();
    $id2 = $objusuario->getId();
  
}

$total = $_GET['total'];
$metodo_pago="paypal";
$direccion = $_GET['direccion'];
$ventas->setIdUsuario($id);
$ventas->setTotal($total);
$ventas->setMetodoPago($metodo_pago);
$ventas->setDireccion($direccion);

$controller_ventas->agregar($ventas);


$_SESSION["pagado"] = $id;


// Crea un formulario HTML de forma dinámica
echo '<form id="redirectForm" action="carrito" method="POST">';
echo '<input type="hidden" name="dato" >';
echo '</form>';

// Usa JavaScript para enviar el formulario automáticamente
echo '<script type="text/javascript">';
echo 'document.getElementById("redirectForm").submit();';
echo '</script>';






?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de la URL</title>
</head>
<body>

    <h1>Detalles Recibidos</h1>
    <div id="detallesContainer">
        <?php
            // Verificar si 'detalles' está presente en los parámetros de la URL
            if (isset($_GET['detalles'])) {
                // Decodificar el parámetro 'detalles' (que está en formato JSON)
                $detallesJson = urldecode($_GET['detalles']);
                $detalles = json_decode($detallesJson, true);


                
            }
        ?>
    </div>

</body>
</html>
