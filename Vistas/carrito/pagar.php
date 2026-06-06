<?php

$usuario = new Usuario();
$conexion = new conexion();
$carrito = new Carrito();
$contoller_usuario = new controller_usuario();
$controller_carrito = new ControllerCarrito();


$id;
$nombre;
$apellido;
$correo = "";
$telefono;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['total'])) {
        $total = $_POST['total'];
        $contador = 

        $_SESSION["total"] = $total;
    }
}

$totals = isset($_SESSION["total"]) ? $_SESSION["total"] : 0;



if (isset($_SESSION["usuario"])) {
    
    $correo = $_SESSION["usuario"];
}
$usuario->setEmail($correo);
foreach ($contoller_usuario->findUsuariogmail($usuario) as $objusuario) {
    
    $id = $objusuario->getId();
    $nombre = $objusuario->getNombre();
    $apellido = $objusuario->getApellido();
    $correo = $conexion->encriptar2("desencriptar", $objusuario->getEmail());
    $telefono = $conexion->encriptar2("desencriptar", $objusuario->getTelefono());
}


?>



<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Pago</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="<?php echo URL;?>CSS/menucliente.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script
        src="https://www.paypal.com/sdk/js?client-id=Ab-4_c5JBdWKtlVFtCVVhOFt_69hBNvHs7JCq_mG3a0v2492dwljhayo6Nx_hSL4eWewmz-h0-qyeuTG&currency=USD">
    </script>

    <script>
    let pago = "";

    function seleccion() {
        pago = document.getElementById('metodo_pago').value;

        metodopago();
    }

    function metodopago() {


        const efectivo = document.getElementById('efectivo');
        const paypal = document.getElementById('paypal-button-container');

        efectivo.style.display = 'none';
        paypal.style.display = 'none';
        if (pago === "paypal") {
            paypal.style.display = 'block';
        } else if (pago === "efectivo") {
            efectivo.style.display = 'block'
        }
    }

    let valor = "";

    function obtenerValor() {
        valor = document.getElementById("address").value;

    }
    </script>

    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f4f4;
    }

    
    h2,
    h3 {
        color: #333;
    }

    /* Barra de navegación */
    .navbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #4b3d3b;
        padding: 15px;
    }

    .navbar .logo h1 {
        color: white;
    }

    .navbar .nav-items a {
        color: white;
        text-decoration: none;
        margin-left: 20px;
    }

    /* Sección de pago */
    .payment-section {
        max-width: 1200px;
        margin: 50px auto;
        padding: 20px;
        background-color: white;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .payment-section h2 {
        text-align: center;
        margin-bottom: 30px;
    }

    .payment-container {
        display: flex;
        justify-content: space-between;
    }

    .buyer-info,
    .payment-info {
        width: 45%;
    }

    .buyer-info h3,
    .payment-info h3 {
        margin-bottom: 20px;
    }

    .buyer-info label,
    .payment-info label {
        display: block;
        margin-bottom: 5px;
    }

    .buyer-info input,
    .payment-info select {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .payment-info select {
        padding: 10px;
        background-color: #fff;
    }

    .pay-btn {
        display: block;
        width: 100%;
        padding: 15px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .pay-btn:hover {
        background-color: #45a049;
    }

    /* Responsivo */
    @media (max-width: 768px) {
        .payment-container {
            flex-direction: column;
        }

        .buyer-info,
        .payment-info {
            width: 100%;
        }
    }


    /* Estilos para el botón */
    .btn-efectivo {
        background-color: #4CAF50;
        /* Color verde similar al del dinero */
        color: white;
        font-size: 16px;
        font-weight: bold;
        padding: 12px 24px;
        border: 2px solid #388E3C;
        /* Borde ligeramente más oscuro */
        border-radius: 8px;
        cursor: pointer;
        box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.2);
        transition: background-color 0.3s, box-shadow 0.3s;
        display: inline-flex;
        align-items: center;
    }

    /* Efecto hover para el botón */
    .btn-efectivo:hover {
        background-color: #45A049;
        /* Color más claro al pasar el ratón */
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.3);
    }

    /* Efecto de clic para el botón */
    .btn-efectivo:active {
        background-color: #388E3C;
        /* Color ligeramente más oscuro cuando se hace clic */
        box-shadow: 0px 3px 7px rgba(0, 0, 0, 0.2);
    }

    /* Icono de dinero (usando un emoji) */
    .btn-efectivo .icono {
        margin-right: 8px;
        font-size: 20px;
        /* Tamaño del icono */
    }
    </style>
</head>

<body>
    <header>
        <h1 class="boton">Cafetería Mazapán</h1>

        <nav class="boton">
            <a href="Cliente">Inicio</a>

            <a href="Cliente">Productos</a>

            <a href="Ajustes">Perfil</a>
            <a href="<?php echo URL;?>deslogueo.php">Cerrar session</a>
        </nav>
    </header>

    <!-- Sección de Pago -->
    <section class="payment-section">
        <h2>Finalizar Compra</h2>
        <div class="payment-container">
            <!-- Formulario de datos del comprador -->
            <div class="buyer-info">
                <h3>Información del Comprador</h3>
                <form action="#" method="POST">
                    <label for="name">Nombre Completo:</label>
                    <input type="text" id="name" value="<?php echo $nombre ." ". $apellido;?>" name="name" required>

                    <label for="email">Correo Electrónico:</label>
                    <input type="email" id="email" value="<?php echo $correo;?>" name="email" required>

                    <label for="phone">Número de Teléfono:</label>
                    <input type="tel" id="phone" value="<?php echo $telefono;?>" name="phone" required>

                    <label for="address">Dirección de Envío:</label>
                    <input type="text" id="address" oninput="obtenerValor()" name="address" required>

                    <label for="address">Total:</label>
                    <input type="text" id="total" value="<?php echo $totals;?>" readonly>

                    <label for="address">Total:</label>
                    <select name="metodo_pago" class="form-control" id="metodo_pago" onchange="seleccion()">
                        <option value="">--Seleccione--</option>
                        <option value="paypal">PayPal</option>
                        <option value="efectivo">Efectivo</option>
                    </select>



                </form>
            </div>

            <!-- Formulario de pago -->
            <div class="payment-info">



                <div id="paypal-button-container" style="display: none;"></div>

                <form action="pagadodinero" method="get">
                    <input type="hidden" id="direccion" name="direccion" readonly>
                    <input type="hidden" id="total" value="<?php echo $totals;?>" name="total" readonly>

                    <button id="efectivo" style="display: none;" class="btn-efectivo">
                        <span class="icono">💵</span>
                        Pagar con Efectivo
                    </button>

                </form>


            </div>

        </div>
    </section>






    <script>
    document.getElementById("address").addEventListener("input", function() {
        document.getElementById("direccion").value = this.value;
    });


    function validateForm() {
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;

        if (name === '' || email === '' || phone === '' || address === '') {
            alert('Por favor, completa todos los campos.');
            return false;
        }
        return true;
    }



    function validateForm() {
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const address = document.getElementById('address').value;

        if (name === '' || email === '' || phone === '' || address === '') {
            alert('Por favor, completa todos los campos.');
            return false;
        }
        return true;
    }

    paypal.Buttons({
        fundingSource: paypal.FUNDING.PAYPAL,
        style: {
            shape: 'pill'
        },
        createOrder: function(data, actions) {
            // Validar formulario antes de crear la orden
            if (!validateForm()) {
                return;
            }
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: '<?php echo $totals; ?>'
                    }
                }]
            });
        },

        onApprove: function(data, actions) {
            return actions.order.capture().then(function(detalles) {


                console.log(detalles);


                // Convertir detalles a una cadena de consulta
                const detallesString = JSON.stringify(detalles);

                // Codificar la cadena para pasarla como parámetro
                const encodedDetalles = encodeURIComponent(detallesString);

                // Redirigir a otra página con los datos como parámetros
                window.location.href = `proce?detalles=${encodedDetalles}&total=${<?php echo $totals; ?>}
                &direccion=${encodeURIComponent(valor)}`;


            });
        },

        onCancel: function(data) {
            alert("Pago cancelado");
        }
    }).render('#paypal-button-container');
    </script>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>


</body>

</html>