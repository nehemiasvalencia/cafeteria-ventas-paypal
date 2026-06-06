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

echo $total = $_GET['total'];
echo $metodo_pago="efectivo";
echo $direccion = $_GET['direccion'];
$ventas->setIdUsuario($id);
$ventas->setTotal($total);
$ventas->setMetodoPago($metodo_pago);
$ventas->setDireccion($direccion);

$controller_ventas->agregar($ventas);


$_SESSION["pagado"] = $id;


echo '<form id="redirectForm" action="carrito" method="POST">';
echo '<input type="hidden" name="dato" value="' . htmlspecialchars($dato) . '">';
echo '</form>';

// Usa JavaScript para enviar el formulario automáticamente
echo '<script type="text/javascript">';
echo 'document.getElementById("redirectForm").submit();';
echo '</script>';






?>