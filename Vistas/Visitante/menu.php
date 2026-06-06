<style>

</style>

<h1>Cafetería Mazapán</h1>

<nav>
    <a href="Normal">Inicio</a>
   
        <a href="Normal">Productos</a>
        
    
    <a href="<?php echo URL;?>login">Iniciar Sesion</a>
    <a href="<?php echo URL;?>registro">Registrarse</a>
</nav>



<?php 
$url = isset($_GET["url"]) ? $_GET["url"] : null;

if ($url != 'carrito') {
   
    echo "<a href='carrito' class='cart-link'>Carrito</a>";
}
else{
}
?>