<?php

$usuario = new Usuario();
$contoller_usuario = new controller_usuario();
$conexion = new conexion();

$errorMessage = ""; // Variable para el mensaje de error

if (isset($_POST['ok'])) {
    $email = $_POST["Email"];
    $emailencriptado = $conexion->encriptar2("encriptar", $email);

    $patron = $_POST["Password"];
    $patronencriptado = $conexion->encriptar2("encriptar", $patron);

    $usuario->setEmail($emailencriptado);
    $usuario->setContra($patronencriptado);

    $mensague = false;
    foreach ($contoller_usuario->login($usuario) as $objusuario) {
        if (
            $objusuario->getEmail() == $emailencriptado && $objusuario->getContra() == $patronencriptado && $objusuario->getRol() == "Admin"
            && $objusuario->getEstado() == "A"
        ) {
            $id=$objusuario->getEmail();
            $_SESSION["nivel"] = 'Admin';
            $_SESSION["usuario"] = $id;
            header('location: Inicio');
            exit;
        } elseif (
            $objusuario->getEmail() == $emailencriptado && $objusuario->getContra() == $patronencriptado && $objusuario->getRol() == "Admin"
            && $objusuario->getEstado() == "I"
        ) {
            $IMessage = "Su cuenta ha sido suspendida.";
            $mensague = true;
        } elseif ($objusuario->getEmail() == $emailencriptado && $objusuario->getContra() == $patronencriptado) {
            $id=$objusuario->getEmail();
            $_SESSION["nivel"] = 'usuario';
            $_SESSION["usuario"] = $id;
            header('location: Cliente');
            exit;
        }
    }

    if (!$mensague) {
        $errorMessage = "Las contraseña o correo son inválidos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="<?php echo URL;?>CSS/login.css" rel="stylesheet" />
    
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body>

    <header>
        <h1>Cafetería Mazapán</h1>
    </header>

    <div class="form-container mt-5">
        <h2>Iniciar sesión</h2>
        <form action="" method="post">
            <div class="form-floating mb-3">
                <input type="email" class="form-control"
                    value="<?php echo isset($_POST['Email']) ? $_POST['Email'] : ''; ?>" id="inputEmail" name="Email"
                    placeholder="name@example.com" required>
                <label for="inputEmail">Correo</label>
                <div id="emailError">Por favor, ingresa un correo válido.</div>
            </div>

            <div class="form-floating mb-3">
                <input type="password" value="<?php echo isset($_POST['password']) ? $_POST['password'] : ''; ?>"
                    class="form-control" id="inputPassword" name="Password" placeholder="Contraseña" required>
                <label for="inputPassword">Contraseña</label>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" id="inputRememberPassword" type="checkbox" />
                <label class="form-check-label" for="inputRememberPassword">Recordar contraseña</label>
            </div>

            <button class="btn" type="submit" name="ok">Ingresar</button>

            <div class="text-center">
                <p>¿No tienes una cuenta? <a href="registro">Regístrate</a></p>
                <a href="<?php echo URL;?>Normal">Volver</a>
            </div>
        </form>
    </div>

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
                    <?php if (isset($IMessage)) echo $IMessage; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mostrar el modal si hay un mensaje -->
    <?php if (!empty($errorMessage)) : ?>
        <script src="<?php echo URL; ?>JS/modal.js"></script>
    <?php endif; ?>
    <?php if (!empty($IMessage)) : ?>
        <script src="<?php echo URL; ?>JS/modal.js"></script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="<?php echo URL; ?>JS/email.js"></script>

</body>

</html>