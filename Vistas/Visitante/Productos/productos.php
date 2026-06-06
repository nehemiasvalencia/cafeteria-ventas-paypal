<?php

$usuario = new Usuario();
$producto = new Producto();
$carrito = new Carrito();
$controller_usuario = new Controller_usuario();
$controller_producto = new Controller_producto();
$controller_carrito = new ControllerCarrito();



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


