<?php

$usuario = new Usuario();
$producto = new Producto();
$carrito = new Carrito();
$controller_usuario = new Controller_usuario();
$controller_producto = new Controller_producto();
$controller_carrito = new ControllerCarrito();

$id;
$nombre;
$apellido;
$correo = "";
if (isset($_SESSION["usuario"])) {
    $correo = $_SESSION["usuario"];
}

$usuario->setEmail($correo);

foreach ($controller_usuario->findUsuariogmail($usuario) as $objusuario) {
    $id = $objusuario->getId();
    $nombre = $objusuario->getNombre();
    $apellido = $objusuario->getApellido();
}

$carrito->setIdUsuario($id);
$id_poo = [];
foreach ($controller_carrito->consultarporusuario($carrito) as $objcarrito) {
    $id_poo[] = $objcarrito->getIdProducto(); 
}

if (isset($_POST['product_id']) && isset($_POST['user_id'])) {
    $id_producto = $_POST['product_id'];
    $id_usuario = $_POST['user_id'];
    $precio= 0;
    $producto->setIdProducto($id_producto);

    foreach($controller_producto->consultaporid($producto) as $objproducto){
        if ($objproducto->getPromocion() == 0) {
            $precio= $objproducto->getPrecio();
        }else{
            $precio= $objproducto->getPromocion();
        }
        
    }
    
    $carrito->setIdProducto($id_producto);
    $carrito->setIdUsuario($id_usuario);
    $carrito->setPrecio($precio);

    if (!in_array($id_producto, $id_poo)) {
        if ($controller_carrito->agregar($carrito)) {
           
        } 
    } 
    exit; 
}



$prueba = 0;
if (isset($_POST["buscar"])) {
    $produ = $_POST["buscar"];
    $producto->setNombreProducto($produ);
    

    $hola= 0;
    $prueba = $controller_producto->consultaporNombre($producto) ;

    
}



//se inserta el color en esta pagina por que en el css no lo agarra
?>
<style>
.card {
    background-color: #c2b28b;  
}
</style>


<div class="search-container">
        <form  method="post">
            <input type="text" class="search-box" id="buscar" name="buscar" placeholder="Buscar Producto" required>
            <button type="submit" class="search-button">Buscar</button>
        </form>
    </div>

<section id="productos" class="menu">
    <div id="bebidas" class="menu">
    <?php
        


        if (isset($hola) && $prueba) {
            foreach ($controller_producto->consultaporNombre($producto) as $objproducto) {
                echo '<div class="card">';
                echo '<img src="' . $objproducto->getImagenURL() . '" alt="' . $objproducto->getNombreProducto() . '"
                    style="width:200px;height:200px;">';
                echo '<h2>' . $objproducto->getNombreProducto() . '</h2>';
                echo '<p>' . $objproducto->getDescripcion() . '</p>';
                echo '<p>Precio: ' . $objproducto->getPrecio() . '</p>';
                if ($objproducto->getPromocion() != 0) {
                    echo '<p>Promocion: ' . $objproducto->getPromocion() . '</p>';
                    # code...
                }
                echo '<p>Tamaño: ' . $objproducto->getTamano() . '</p>';
                echo '<button class="add-to-cart" data-product-id="' . $objproducto->getIdProducto() . '">Agregar al Carrito</button>';
                echo '</div>';
            }
        }
        elseif  ( isset($hola) && !$prueba ){
            echo "No se encontro dicho producto";
        }
        else {
            
            foreach ($controller_producto->consulta() as $objproducto) {
                echo '<div class="card">';
                echo '<img src="' . $objproducto->getImagenURL() . '" alt="' . $objproducto->getNombreProducto() . '"
                    style="width:200px;height:200px;">';
                echo '<h2>' . $objproducto->getNombreProducto() . '</h2>';
                echo '<p>' . $objproducto->getDescripcion() . '</p>';
                echo '<p>Precio: ' . $objproducto->getPrecio() . '</p>';
                if ($objproducto->getPromocion() != 0) {
                    echo '<p>Promocion: ' . $objproducto->getPromocion() . '</p>';
                    # code...
                }
                echo '<p>Tamaño: ' . $objproducto->getTamano() . '</p>';
                echo '<button class="add-to-cart" data-product-id="' . $objproducto->getIdProducto() . '">Agregar al Carrito</button>';
                echo '</div>';
            }
            
        }
        ?>
    </div>
</section>

