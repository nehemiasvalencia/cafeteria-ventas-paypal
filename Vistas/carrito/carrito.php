<?php
$usuario = new Usuario();
$carrito = new carrito();
$controller_carrito = new ControllerCarrito();
$controller_usuario = new Controller_usuario();


$id;
$nombre;
$apellido;
$correo = "";
if (isset($_SESSION["usuario"])) {
    $correo = $_SESSION["usuario"];

    

if (isset($_SESSION["pagado"])) {
    $errorMessage = "Gracias por su compra.";
    unset($_SESSION['pagado']);
}
$usuario->setEmail($correo);

foreach ($controller_usuario->findUsuariogmail($usuario) as $objusuario) {
    $id = $objusuario->getId();
    $nombre = $objusuario->getNombre();
    $apellido = $objusuario->getApellido();
}

$idproducto;
$nombre_categoria;
$usuario;
$nombreproducto;
$descripcion;
$precio;
$img;
$tamano;
$stock;
$promocion;


$carrito->setIdUsuario($id);
$contador = 0;
$cantidad = 1;
$subtotal = 0;


if (isset($_POST['eli'])) {
    $id = $_POST["eli"];
    $carrito->setIdCarrito($id);

    $controller_carrito->eliminar($carrito);
} 


if(isset($_POST["p"])){
              
    $total = $_POST["p"];

  if($total > 0){
    echo '<form id="redirectForm" action="pago" method="post">';
    echo '<input type="hidden" name="total" value="' . $total . '">';
    echo '</form>';
    
    echo '<script type="text/javascript">';
    echo 'document.getElementById("redirectForm").submit();';  
    echo '</script>';
     
     
  }
  else{
     $errorMessage = "No hay productos en el carrito.";
  }
 }


 
if (isset($_POST['id'])) {
    $carrito_id = $_POST['id'];
    $precio = $_POST['precio'];
    $cantidad = $_POST['cantidad'];

    $carrito->setIdCarrito($carrito_id);
    $carrito->setCantidad($cantidad);
    $carrito->setPrecio($precio);

    $controller_carrito->actualizarCantidad($carrito);
}

    
}

$url;

if (isset($_SESSION['usuario'])) {
    if ($_SESSION['nivel']=="Admin") {
        $url= URL. "Inicio";
       
    }
    else if($_SESSION['nivel']== 'usuario'){
        $url= URL . "Cliente";
     
    }
    
}
else{
    $url = URL."Normal";
}

?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - Cafetería Mazapán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link href="<?php echo URL;?>CSS/impridetalle.css" rel="stylesheet" />
    <link href="<?php echo URL;?>CSS/carrito.css" rel="stylesheet" />


    
</head>

<body>






    <section class="carrito">
        
<div class="product-list">
<h2>Carrito de Compras</h2>
            <table>
                <thead>
                    <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Precio Unitario</th>
                    <th>Precio Promoción</th>
                    <th>Tamaño</th>
                    <th>Imagen</th>
                    <th>Cantidad</th>
                    <th>Sub Total</th>
                    <th>Eliminar</th>

                    </tr>
                </thead>
                <tbody>
                <?php $contador = 0;
                $productos = $controller_carrito->consultarporusuario($carrito);

                if (empty($productos)) {
                    echo "<tr>
                        <td colspan='9' style='text-align:center;'>El carrito está vacío</td>
                    </tr>";
                } else {
                    foreach ($productos as $objusuario) {
                        $contador++;

                        $id = $objusuario->getIdProducto();
                        $nombre = $objusuario->getNombreProducto();
                        $cantidad = $objusuario->getIdCategoria();
                        $precio = $objusuario->getPrecio();
                        $tamaño = $objusuario->getTamano();
                        $promocion = $objusuario->getStock();
                        $id_carroto = $objusuario->getPromocion();
                        $img = $objusuario->getImagenURL();
                        $subTotal = number_format($precio, 2); // Subtotal inicial

                        echo "<tr>
    <td>{$contador}</td>
    <td style='display:none;' >{$id_carroto}</td>
    <td>{$nombre}</td>";
    
    if($promocion == 0){
        echo "<td id='price_$id_carroto'>\$" . number_format($precio, 2) . "</td>";
    }else{
        echo "<td >\$" . number_format($precio, 2) . "</td>";
    }


    
    if($promocion == 0){
        echo "<td>No cuenta con promocion</td>";
    }else{
        echo "<td id='price_$id_carroto'>\$" . number_format($promocion, 2) . "</td>";
    }



echo " <td><img src=\"{$img}\" alt=\"{$nombre}\" width=\"50\" height=\"50\"></td>
    <td>{$tamaño}</td>
    <td>
    <form method='post' style='display:inline;'>";

if ($promocion == 0) {
    echo "<input type='hidden' name='precio' value='" . number_format($precio, 2) . "'>";
} else {
    echo "<input type='hidden' name='precio' value='" . number_format($promocion, 2) . "'>";
}

    echo "
    <input style='display:none;'name='id' value='{$id_carroto}' >
    <input type='hidden' id='cantidad_{$id_carroto}' value={$cantidad}  >
        <button  onclick='decrement({$id_carroto})'>-</button>
        <input type='text' readonly name='cantidad' id='numberField_{$id_carroto}' value='1' min='1' style='width: 50px; text-align: center;' readonly>
        <button onclick='increment({$id_carroto})'>+</button>
        </form>
    </td>
    <td id='total_{$id_carroto}' class='subtotal'>\${$subTotal}</td>
    <td>
        <form method='post' style='display:inline;'>
            <button type='submit' name='eli' value='{$id_carroto}' class='btn btn-outline-danger' title='Eliminar producto'>
                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash' viewBox='0 0 16 16'>
                    <path d='M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z' />
                    <path d='M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z' />
                </svg>
            </button>
        </form>
    </td>
</tr>";

                    
                    }
                }
                ?>
                </tbody>
            </table>
        </div>



        <div class="total">
            <p>Total a Pagar: <strong id="totalGeneral">$0.00</strong></p>
        </div>

        <div class="pago">
            <form method="post">
                <input type="hidden" name="canti" value=<?php echo $contador?>>

                <button name="p" id="totalGeneralInput">Pagar</button>

            </form>
        </div>

        <div class="pago">
            <a href="<?php echo $url;?>" class="btn">Volver</a>

        </div>

    </section>


    <div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="messageModalLabel">Mensaje</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php if (isset($errorMessage)) echo $errorMessage; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

   



    <script>
    function getPrice(productId) {
        return parseFloat(document.getElementById('price_' + productId).innerText.replace('$', ''));
    }

    function increment(productId) {
        var numberField = document.getElementById('numberField_' + productId);
        var currentValue = parseInt(numberField.value);

        var cantidadField = document.getElementById('cantidad_' + productId);
        var cantidad = parseInt(cantidadField.value);

        numberField.value = currentValue + 1;
        saveQuantity(productId, numberField.value);
        updateTotal(productId);
    }

    function decrement(productId) {
        var numberField = document.getElementById('numberField_' + productId);
        var currentValue = parseInt(numberField.value);
        if (currentValue > 1) {
            numberField.value = currentValue - 1;
            saveQuantity(productId, numberField.value);
            updateTotal(productId);
        }
    }




    function updateTotal(productId) {
        var numberField = parseInt(document.getElementById('numberField_' + productId).value);
        var price = getPrice(productId);
        var total = price * numberField;
        document.getElementById('total_' + productId).innerText = total.toFixed(2);
        updateTotalGeneral();
    }


    function updateTotalGeneral() {
        var totalGeneral = 0;
        var productIds = document.querySelectorAll('[id^="total_"]'); // Encuentra todos los IDs de totales

        productIds.forEach(function(productIdElement) {
            var productId = productIdElement.id.split('_')[1]; // Extraer el ID del carrito
            var totalProduct = parseFloat(document.getElementById('total_' + productId).innerText);
            totalGeneral += totalProduct;
        });

        document.getElementById('totalGeneral').innerText = '$' + totalGeneral.toFixed(2);
        document.getElementById('totalGeneralInput').value = totalGeneral.toFixed(2);
    }

    function saveQuantity(productId, quantity) {
        localStorage.setItem('quantity_' + productId, quantity)
    }

    function loadQuantity(productId) {
        var storedQuantity = localStorage.getItem('quantity_' + productId);
        return storedQuantity ? parseInt(storedQuantity) : 1;
    }

    function initializeTotals() {
        var productIds = document.querySelectorAll(
        '[id^="numberField_"]'); // Encuentra todos los IDs de campos de número
        productIds.forEach(function(productFieldElement) {
            var productId = productFieldElement.id.split('_')[1]; // Extraer el ID del carrito
            var storedQuantity = loadQuantity(productId);
            document.getElementById('numberField_' + productId).value = storedQuantity;
            updateTotal(productId);
        });
    }

    window.onload = initializeTotals;
    </script>

    <?php if (!empty($errorMessage)) : ?>
    <script src="<?php echo URL; ?>JS/modal.js"></script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>

</html>