<?php

$conexion = new conexion();

$ventas = new Venta();
$controller_ventas  = new controller_ventas();
$fecha_actual = date("Y-m-d");

$ventas->setFecha($fecha_actual);





?>


<div class="d-flex gap-3">
  <div class="card" style="width: 18rem; margin:20px;">
    <div class="card-body">
      <h5 class="card-title">Ventas de la Semana</h5>
      <h6 class="card-subtitle mb-2 text-muted">Resumen semanal</h6>
      <p class="card-text">Esta semana se realizaron <?php foreach ($controller_ventas->consultaventassemana() as $objventascount) {
                                                        echo $objventascount->getIdUsuario();
                                                      } ?> ventas.</p>
      <form action='semana' method='post'>
        <button type='submit' name='id' class='b' value=".$objventas->getIdVenta().">Ver Detalles</button>
      </form>
    </div>
  </div>

  <div class="card" style="width: 18rem; margin:20px;">
    <div class="card-body">
      <h5 class="card-title">Ventas del Día</h5>
      <h6 class="card-subtitle mb-2 text-muted">Resumen diario</h6>
      <p class="card-text">Hoy se realizaron <?php foreach ($controller_ventas->consultaventas($ventas) as $objventascount) {
                                                echo $objventascount->getIdVenta();
                                              } ?> ventas.</p>
      <form action='dia' method='post'>
        <button type='submit' name='id' class='b' value=".$objventas->getIdVenta().">Ver Detalles</button>
      </form>
    </div>
  </div>

  <div class="card" style="width: 18rem; margin:20px;">
    <div class="card-body">
      <h5 class="card-title">Ventas del Mes</h5>
      <h6 class="card-subtitle mb-2 text-muted">Resumen mensual</h6>
      <p class="card-text">Este mes se realizaron <?php foreach ($controller_ventas->consultaventasmes() as $objventascount) {
                                                    echo $objventascount->getIdUsuario();
                                                  } ?> ventas.</p>
      <form action='mes' method='post'>
        <button type='submit' name='id' class='b' value=".$objventas->getIdVenta().">Ver Detalles</button>
      </form>
    </div>
  </div>

  <div class="card" style="width: 18rem; margin:20px;">
    <div class="card-body">
      <h5 class="card-title">Ventas del Año</h5>
      <h6 class="card-subtitle mb-2 text-muted">Resumen Anual</h6>
      <p class="card-text">Este año se realizaron <?php foreach ($controller_ventas->consultaventasaño() as $objventascount) {
                                                    echo $objventascount->getFecha();
                                                  } ?> ventas.</p>
      <form action='anio' method='post'>
        <button type='submit' name='id' class='b' value=".$objventas->getIdVenta().">Ver Detalles</button>
      </form>
    </div>
  </div>
</div>







<div class="container-fluid mt-3">
  <div class="row">

    <!-- Columna para la tabla -->
    <div class="col-sm-12 col-md-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <div>
            <i class="fas fa-table me-1"></i>
            Consulta de productos
          </div>


        </div>

        <div class="card-body">
          <table id="datatablesSimple" class="table table-striped table-bordered table-hover">
            <thead>
              <tr>
                <th>id</th>
                <th>Fecha</th>
                <th>Comprador</th>
                <th>Total</th>
                <th>Metodo Pago</th>
                <th>Direccion</th>
                <th>Acciones</th>

              </tr>
            </thead>
            <tfoot>
              <tr>
                <th>id</th>
                <th>Fecha</th>
                <th>Comprador</th>
                <th>Total</th>
                <th>Metodo Pago</th>
                <th>Direccion</th>
                <th>Acciones</th>
              </tr>
            </tfoot>
            <tbody>
              <?php


              foreach ($controller_ventas->consultargeneral() as $objventas) {


                $correo = $conexion->encriptar2("desencriptar", $objventas->getIdUsuario());

                echo "<tr>
    <td>" . $objventas->getIdVenta() . "</td>
    <td>" . $objventas->getFecha() . "</td>
    <td>" . $correo . "</td>
    <td>" . $objventas->getTotal() . "</td>
    <td>" . $objventas->getMetodoPago() . "</td>
    <td>" . $objventas->getDireccion() . "</td>
    <td>
        <form action='detalles' method='post'>
<button type='submit' name='id' class='b'  value=" . $objventas->getIdVenta() . ">Ver Detalles</button>
</form>
    
    </td>
</tr>";
              }
              ?>

            </tbody>

          </table>
        </div>
      </div>
    </div>
  </div>
</div>