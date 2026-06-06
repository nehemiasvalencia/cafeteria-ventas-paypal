<?php 

$conexion = new conexion();
$ventas = new Venta();
$detalles = new Detalles_venta();
$controller_ventas  = new controller_ventas();
$controller_Detalles = new controller_detalles_venta();

$fecha_actual = date("Y-m-d");

$ventas->setFecha($fecha_actual);
?>


<div class="container mt-5">
    <div class="product-list">
        <h3>Ventas del dia</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Comprador</th>
                    <th>Total</th>
                    <th>Método de Pago</th>
                    <th>Dirección</th>
                </tr>
            </thead>
            <tbody>
            <?php
                
                foreach($controller_ventas->consultaventasdia($ventas) as $objventas){
                    $correo = $conexion->encriptar2("desencriptar", $objventas->getIdUsuario());

                   
                    echo "
                    
                    <tr>
                    <td>".$objventas->getIdVenta()."</td>
                    <td>".$objventas->getFecha()."</td>
                    <td>".$correo."</td>
                    <td>".$objventas->getTotal()."</td>
                    <td>".$objventas->getMetodoPago()."</td>
                    <td>".$objventas->getDireccion()."</td>
                </tr>
                    ";
                }

            ?>              </tbody>
        </table>
        <a href="Inicio" class="bnt boton">Volver al Dashboard</a>
        <a href="#" onclick="window.print()" class="bnt bnt-imprimir boton">Imprimir Reporte</a>
    </div>
</div>
