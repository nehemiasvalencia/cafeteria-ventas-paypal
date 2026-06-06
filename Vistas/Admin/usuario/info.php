<?php

$conexion = new conexion();
$usuario = new Usuario();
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

<style>
    .profile-card {
            width: 300px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            text-align: center;
        }

        .profile-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .profile-card h2 {
            font-size: 1.5em;
            color: #333;
            margin-bottom: 5px;
        }

        .profile-card p {
            font-size: 0.9em;
            color: #666;
            margin: 5px 0;
        }

        .profile-card p span {
            font-weight: bold;
            color: #333;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            font-size: 0.9em;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-edit {
            background-color: #4CAF50;
            color: white;
        }

        .btn-edit:hover {
            background-color: #45a049;
        }

        .btn-add {
            background-color: #2196F3;
            color: white;
        }

        .btn-add:hover {
            background-color: #1976D2;
        }

        .icon {
            font-size: 1.2em;
        }
    </style>
</style>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="profile-container">
        <div class="profile-card">
            <?php
            echo "  <div class='profile-header'>
                <img src='" . $img . "' alt='Foto de perfil' class='profile-pic' alt='Avatar'>
            </div>
            <div class='profile-details'>
                <label for='Nombre' class='form-label'>" . $nombre  . "</label>
                <p><strong>Correo:</strong>" . $correo  . "</p>
                <p><strong>Teléfono:</strong> " . $telefono  . "</p>
            </div>
            <div class='buttons'>
                <button class='edit-btn' data-bs-toggle='modal' data-bs-target='#editarperfil'
                
                data-bs-toggle='modal' data-bs-target='#messageModal'
                                        data-id='" . $id . "'
                                        data-nombre='" . htmlspecialchars($nombre) . "'
                                        data-apellido='" . htmlspecialchars($apellido) . "'
                 data-correo='" . htmlspecialchars($correo) . "' 
                 data-telefono='" . htmlspecialchars($telefono) . "'
                
                
                
                
                >✏️ Editar Perfil</button>
                
                <button class='add-btn' onclick='agregarUsuario()'>➕ Agregar Usuario</button>
            </div>
        </div>";
            ?>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="editarperfil" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="messageModalLabel">Agregar productos</h5>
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="submit" name="agregar" class="btn btn-primary">Agregar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const editarPerfilModal = document.getElementById('editarperfil'); 
                if (editarPerfilModal) {
                    editarPerfilModal.addEventListener('show.bs.modal', (event) => {
                        const button = event.relatedTarget;

                        const id = button.getAttribute('data-id');
                        const nombre = button.getAttribute('data-nombre');
                        const apellido = button.getAttribute('data-apellido');
                        const correo = button.getAttribute('data-correo');
                        const telefono = button.getAttribute('data-telefono');

                        document.getElementById('Nombre').value = nombre;
                        document.getElementById('Apellido').value = apellido;
                        document.getElementById('correo').value = correo;
                        document.getElementById('inputTelefono').value = telefono;
                    });
                }
            });
        </script>

</body>

</html>