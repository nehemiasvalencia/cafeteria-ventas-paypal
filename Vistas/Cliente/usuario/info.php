<?php



$conexion = new conexion();
$usuario = new Usuario();
$ventas = new Venta();
$controller_ventas  = new controller_ventas();
$contoller_usuario = new controller_usuario();



$id;
$img;
$nombre;
$apellido;
$correo = "";
$telefono;
$patron;
if (isset($_SESSION["usuario"])) {

    $correo = $_SESSION["usuario"];
}

$usuario->setEmail($correo);


foreach ($contoller_usuario->findUsuariogmail($usuario) as $objusuario) {

    $img = $objusuario->getImagenURL();
    $id = $objusuario->getId();
    $nombre = $objusuario->getNombre();
    $apellido = $objusuario->getApellido();
    $correo = $conexion->encriptar2("desencriptar", $objusuario->getEmail());
    $telefono = $conexion->encriptar2("desencriptar", $objusuario->getTelefono());
    $patron = $objusuario->getContra();
}


$ventas->setIdUsuario($id);




if (isset($_POST["agregar"])) {

    $imagen = "";

    if (isset($_FILES["image"])) {
        if ($_FILES["image"]["error"] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES["image"]["tmp_name"];
            $original_name = $_FILES["image"]["name"];

            $idUnico = substr(md5(uniqid()), 0, 10);
            $ext = pathinfo($original_name, PATHINFO_EXTENSION);

            $name = "img/Usuario/" . $idUnico . "." . $ext;

            if (move_uploaded_file($tmp_name, $name)) {
                $imagen = $name;
            }
        } else {
            $imagen = $img;
        }
    } else {
        $imagen = $img;
    }

    if (!empty($_POST["contraseña"])) {
        $patronencriptado = $conexion->encriptar2("encriptar", $_POST["contraseña"]);
    } else {
        $patronencriptado = $patron;
    }


    $nombre = $_POST["Nombre"];
    $apellido = $_POST["Apellido"];
    $emailencriptado = $conexion->encriptar2("encriptar", $_POST["correo"]);
    $telefonoencriptado = $conexion->encriptar2("encriptar", $_POST["telefono"]);


    $usuario->setEmail($emailencriptado);

    $usuario->setId($id);
    $usuario->setNombre($nombre);
    $usuario->setApellido($apellido);
    $usuario->setContra($patronencriptado);
    $usuario->setTelefono($telefonoencriptado);
    $usuario->setImagenURL($imagen);

    $contoller_usuario->actualizarimg($usuario);

    foreach ($contoller_usuario->findUsuariogmail($usuario) as $objusuario) {

        $img = $objusuario->getImagenURL();
        $id = $objusuario->getId();
        $nombre = $objusuario->getNombre();
        $apellido = $objusuario->getApellido();
        $correo = $conexion->encriptar2("desencriptar", $objusuario->getEmail());
        $telefono = $conexion->encriptar2("desencriptar", $objusuario->getTelefono());
        $patron = $objusuario->getContra();
    }
}


?>
<div class="container mt-4">
    <div class="profile-card">
        <img src="<?php echo $img ?>" alt="Avatar">
        <h2><?php echo $nombre . " " . $apellido ?></h2>
        <p><span>Correo:</span> <?php echo $correo ?></p>
        <p><span>Teléfono:</span> <?php echo $telefono ?></p>

        <div class="buttons">
            <button data-bs-toggle='modal' data-id="<?php echo $id ?>" data-nombre="<?php echo $nombre ?>"
                data-apellido="<?php echo $apellido ?>" data-correo="<?php echo $correo ?>"
                data-telefono="<?php echo $telefono ?>" data-bs-target='#editarperfil' class="bn">
                <span class="icon">✏️</span> Editar Perfil
            </button>

        </div>

        </div>

        

        <div class="product-list">
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Detalle</th>

                    </tr>
                </thead>
                <tbody>
                    <?php


                    foreach ($controller_ventas->consultarporusuario($ventas) as $objventas) {

                        $fecha = $objventas->getFecha();
                        $timestamp = strtotime($fecha);
                        $formato = date('d, F Y', $timestamp);
                        echo "<tr>
                    <td>" . $objventas->getIdVenta() . "</td>
                    <td>" . $formato . "</td>
                    <td>" . $objventas->getTotal() . "</td>
                    <td>
                        <form action='verdetalles' method='post'>
    <button type='submit' name='id' class='b'  value=" . $objventas->getIdVenta() . ">Ver Detalles</button>
</form>
                    
                    </td>
                </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>


        <div class="pago">
            <a href="<?php echo URL; ?>Cliente" class="bn">Volver</a>
        </div>

    </div>

    <br>



<div class="modal fade" id="editarperfil" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="messageModalLabel">Modificar Perfil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="Nombre" class="form-label">Nombre</label>
                        <input type="text" id="Nombre" name="Nombre" class="form-control"
                            placeholder="Ingrese el nombre del producto" required>
                    </div>
                    <div class="mb-3">
                        <label for="Apellido" class="form-label">Apellido</label>
                        <input type="text" id="Apellido" name="Apellido" class="form-control"
                            placeholder="Ingrese el nombre del producto" required>
                    </div>
                    <div class="mb-3">
                        <label for="Apellido" class="form-label">Contraseña</label>
                        <input type="text" id="Apellido" name="contraseña" class="form-control"
                            placeholder="Si lo deja vacio se guardara la misma contraseña">
                    </div>
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo</label>
                        <input type="email" id="correo" name="correo" class="form-control"
                            placeholder="Ingrese el correo del producto" required>
                    </div>

                    <div class="mb-3">
                        <label for="telefono" class="form-label">Telefono</label>
                        <input type="tel" class="form-control" name="telefono" id="inputTelefono"
                            placeholder="Ingrese su numero de telefono" required>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Subir Imagen</label>
                        <input type="file" id="imageInput" name="image" accept="image/*" class="form-control">
                    </div>
                    <div class="mb-3">
                        <div class="image-preview mt-3" id="imagePreview"
                            style="border: 1px dashed #ccc; padding: 10px; border-radius: 5px; width: 200px; height: 200px; overflow: hidden;">
                            <img id="previewImage" src="" alt="Previsualización de imagen"
                                style="width: 100%; height: 200px; object-fit: contain; display: none;" />
                            <span class="text-muted">Previsualización de imagen
                            </span><br><br>
                            <span class="text-muted">

                                Nota: Si el campo de la foto queda vacio, la foto no se cambiara
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="bn " data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" name="agregar" class="bn">Agregar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<br>