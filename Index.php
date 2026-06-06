<?php

if (!defined('URL')) define("URL", "http://localhost/cafeteria/");
    session_start();

//controladores
require_once("Controladores/Contenido.php");
require_once("Controladores/Conexion.php");
require_once("Controladores/Controllerusuario.php");
require_once("Controladores/Controllercategoria.php");
require_once("Controladores/Controllerproducto.php");
require_once("Controladores/Controllercarrito.php");
require_once("Controladores/Controller_ventas.php");
require_once("Controladores/Controller_detalles_venta.php");







//modelos
require_once("Modelos/usuario.php");
require_once("Modelos/categorias.php");
require_once("Modelos/producto.php");
require_once("Modelos/carrito.php");
require_once("Modelos/ventas.php");
require_once("Modelos/detalles_venta.php");





//vistas

$url = isset($_GET["url"]) ? $_GET["url"] : null;

if ($url === "login") {
    $mostrar = new Contenido();

    $pagina = $mostrar  ->mostrar_contenido();
    require_once($pagina); 
}elseif($url === "registro") {
    $mostrar = new Contenido();

    $pagina = $mostrar  ->mostrar_contenido();
    require_once($pagina); 

}
elseif($url === "pago") {
    $mostrar = new Contenido();

    $pagina = $mostrar  ->mostrar_contenido();
    require_once($pagina); 

}


else {

    
    if (isset($_SESSION['usuario'])) {
        if ($_SESSION['nivel']=="Admin") {
            require_once('Vistas/Admin/index.php');

           
        }
        else if($_SESSION['nivel']== 'usuario'){
            require_once('Vistas/Cliente/index.php');
         
        }
        
        
    } 
    else {
        
        require_once("Vistas/Visitante/index.php");
    }

}






?>