

<h1 class="boton">Cafetería Mazapán</h1>

<nav class="boton">
    <a href="Cliente">Inicio</a>
 
        <a href="Cliente">Productos</a>
       
    <a href="Ajustes" >Perfil</a>
    <a href="<?php echo URL;?>deslogueo.php">Cerrar session</a>
</nav>


<?php 
$url = isset($_GET["url"]) ? $_GET["url"] : null;

if ($url != 'carrito') {
   
    echo "<a href='carrito' class='cart-link boton'>Carrito</a>";
}
else{
}
?>



