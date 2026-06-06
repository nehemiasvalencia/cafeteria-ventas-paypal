<?php
$usuario = new Usuario();
$contoller_usuario = new controller_usuario();
$conexion = new conexion();

$tele = "";
$gmail = "";
foreach ($contoller_usuario->consulta() as $objusuario) {
    $tele = $objusuario->getTelefono();
    $gmail = $objusuario->getEmail();
}

if (isset($_POST['ok'])) {
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $emailencriptado = $conexion->encriptar2("encriptar", $_POST["Email"]);
    $patronencriptado = $conexion->encriptar2("encriptar", $_POST["conta"]);
    $patronencriptado2 = $conexion->encriptar2("encriptar", $_POST["conta2"]);
    $telefonoencriptado = $conexion->encriptar2("encriptar", $_POST["telefono"]);

    $usuario->setNombre($nombre);
    $usuario->setApellido($apellido);
    $usuario->setEmail($emailencriptado);
    $usuario->setContra($patronencriptado);
    $usuario->setTelefono($telefonoencriptado);

    if ($patronencriptado !== $patronencriptado2) {
        $errorMessage = "Las contraseñas no coinciden.";
    } else {
        $ingresar = false;

        if ($gmail == $emailencriptado) {
            $errorMessage = "El correo ya está registrado.";
            $ingresar = true;
        }

        if ($tele == $telefonoencriptado) {
            $errorMessage = "El teléfono ya está registrado.";
            $ingresar = true;
        }

        if (!$ingresar) {
            $contoller_usuario->insertar($usuario);
            $errorMessage = "Se ha registrado exitosamente.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Creación de Cuenta</title>
    <!-- Incluir Bootstrap y jQuery -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="<?php echo URL; ?>CSS/designregis.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body>

    <header>
        <h1>Cafetería Mazapán</h1>
    </header>

    <main>
        <div class="card">
            <div class="card-header">
                <h3>Creación de cuenta</h3>
            </div>
            <div class="card-body">
                <form method="post" onsubmit="return validarContrasenas();">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" name="nombre" class="form-control" oninput="validarSoloLetras(this)"
                                    id="inputNombre" placeholder="Nombre"
                                    value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : ''; ?>" required>
                                <label for="inputNombre">Nombre</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="text" name="apellido" class="form-control"
                                    oninput="validarSoloLetras(this)" id="inputApellido" placeholder="Apellido"
                                    value="<?php echo isset($_POST['apellido']) ? $_POST['apellido'] : ''; ?>" required>
                                <label for="inputApellido">Apellido</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="email" class="form-control" id="inputEmail" name="Email"
                                    placeholder="name@example.com"
                                    value="<?php echo isset($_POST['Email']) ? $_POST['Email'] : ''; ?>" required>
                                <label for="inputEmail">Correo</label>
                                <div id="emailError">Por favor, ingresa un correo válido.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating mb-3">
                                <input type="tel" class="form-control" name="telefono" id="inputTelefono"
                                    placeholder="Teléfono"
                                    value="<?php echo isset($_POST['telefono']) ? $_POST['telefono'] : ''; ?>" required>
                                <label for="inputTelefono">Teléfono</label>
                                <p id="errorTelefono" style="color:red; display:none;">Número de teléfono no válido</p>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="form-floating flex-grow-1">
                                    <input type="password" name="conta" class="form-control" id="telefonoError"
                                        placeholder="Contraseña" required>
                                    <label for="inputContraseña">Contraseña</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group mb-3">
                                <div class="form-floating flex-grow-1">
                                    <input type="password" name="conta2" class="form-control"
                                        id="inputConfirmarContraseña" placeholder="Confirmar Contraseña" required>
                                    <label for="inputConfirmarContraseña">Confirmar Contraseña</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="ok" class="btn btn-primary">Registrar</button>
                    <p class="text-center mt-3">¿Ya tienes una cuenta?<a href="login"> Iniciar sesión</a></p>
                </form>

            </div>
        </div>
    </main>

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
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($errorMessage)) : ?>
        <script src="<?php echo URL; ?>JS/modal.js"></script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="<?php echo URL; ?>JS/email.js"></script>
    <script src="<?php echo URL; ?>JS/letras.js"></script>
    <script src="<?php echo URL; ?>JS/telefono.js"></script>
</body>

</html>