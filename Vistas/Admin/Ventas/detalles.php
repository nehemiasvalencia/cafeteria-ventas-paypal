<?php 


$conexion = new conexion();
$ventas = new Venta();
$detalles = new Detalles_venta();
$controller_ventas  = new controller_ventas();
$controleler_Detalles = new controller_detalles_venta();


 if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $_SESSION['idventa'] = $id;
    }
}



$id= $_SESSION['idventa'];
$formato =0;
$metodo_pago;
$total;
$direccion ;

$ventas->setIdVenta($id);

foreach ($controller_ventas->consultarporid($ventas) as $objventas) {
    $fecha = $objventas->getFecha(); 
                    $timestamp = strtotime($fecha);
                    $formato = date('d, F Y', $timestamp);
    $metodo_pago=$objventas->getMetodoPago();
    $total = $objventas->getTotal();
    $direccion= $objventas->getDireccion();

    
}


$detalles->setIdVenta($id);



?>



    <div class="container mt-5">
        <h2>Detalle del Pedido #<?php echo $id?></h2>

        <div class="order-info">
            <h3>Información del Pedido</h3>
            <p><strong>Número de Pedido: </strong> <?php echo $id?></p>
            <p><strong>Fecha del Pedido: </strong> <?php echo $formato?></p>
            <p><strong>Método de Pago: </strong> <?php echo $metodo_pago?></p>
            <p><strong>Total: </strong><?php echo $total?></p>
        </div>

        <div class="shipping-info">
            <h3>Información de Envío</h3>
            <p><strong>Dirección de Envío: </strong><?php echo $direccion?></p>
            <p><strong>Número de Seguimiento: </strong> <?php echo $id?></p>
        </div>



        <div class="product-list">
        <h3>Ventas de la semana</h3>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Unitario</th>
                </tr>
            </thead>
            <tbody>
            <?php
                
                    foreach($controleler_Detalles->consultaporventa($detalles) as $objdetalles){

                       
                        echo "
                        
                        <tr>
                        <td>".$objdetalles->getProducto()."</td>
                        <td>".$objdetalles->getCantidad()."</td>
                        <td>".$objdetalles->getPrecio_Unitario()."</td>
                    </tr>
                        ";
                    }

                ?>
        </tbody>
        </table>
        <a href="Inicio" class="bnt boton">Volver al Dashboard</a>
        <a href="#" onclick="window.print()" class="bnt bnt-imprimir boton">Imprimir Reporte</a>
    </div>
    </div>


    <br>
