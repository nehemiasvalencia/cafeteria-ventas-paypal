<?php

$categoria = new categoria();
$usuario = new Usuario();
$producto = new producto();
$controller_producto = new controller_producto();
$contoller_usuario = new controller_usuario();
$contoller_categoria = new controller_categorias();
$conexion = new conexion();

$id;
$correo = "";
if (isset($_SESSION["usuario"])) {

    $correo = $_SESSION["usuario"];
}

$usuario->setEmail($correo);


foreach ($contoller_usuario->findUsuariogmail($usuario) as $objusuario) {

    $id = $objusuario->getId();
}


if (isset($_POST['agregar'])) {


    $imagen = "";

    if (isset($_FILES["image"])) {
        if ($_FILES["image"]["error"] === UPLOAD_ERR_OK) {
            $tmp_name = $_FILES["image"]["tmp_name"];
            $original_name = $_FILES["image"]["name"];

            $idUnico = substr(md5(uniqid()), 0, 10);

            $ext = pathinfo($original_name, PATHINFO_EXTENSION);

            $name = "img/producto/" . $idUnico . "." . $ext;

            if (move_uploaded_file($tmp_name, $name)) {
                $imagen = $name;
            }
        }
    }

    $categoria = $_POST["id_categoria"];
    $usuario = $id;
    $nom_producto = $_POST["Nombre"];
    $descripcion = $_POST["Descripción"];
    $precio = $_POST["precio"];
    $tamaño = $_POST["Tamaño"];
    $stock = $_POST["Stock"];

    $producto->setIdCategoria($categoria);
    $producto->setIdUsuario($usuario);
    $producto->setNombreProducto($nom_producto);
    $producto->setDescripcion($descripcion);
    $producto->setPrecio($precio);
    $producto->setImagenURL($imagen);
    $producto->setTamano($tamaño);
    $producto->setStock($stock);

    $controller_producto->agregar($producto);
} else if (isset($_POST['eli'])) {

    $id = $_POST["eli"];
    $producto->setIdProducto($id);
    $controller_producto->eliminar($producto);
} 



?>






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

                    <button class="new-ticket-button btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#addproducto">
                        +
                    </button>
                </div>

                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Producto</th>
                                <th>categoria</th>
                                <th>Persona que lo registro</th>
                                <th>Descripcion</th>
                                <th>Precio</th>
                                <th>Imagen</th>
                                <th>Tamaño</th>
                                <th>Stock</th>
                                <th>Precio promocion</th>
                                <th>Acciones</th>

                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>id</th>
                                <th>Producto</th>
                                <th>categoria</th>
                                <th>Persona que lo registro</th>
                                <th>Descripcion</th>
                                <th>Precio</th>
                                <th>Imagen</th>
                                <th>Tamaño</th>
                                <th>Stock</th>
                                <th>Precio promocion</th>
                                <th>Acciones</th>

                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            foreach ($controller_producto->consulta() as $objproducto) {
                                echo "
                            <tr>
                                <td>" . $objproducto->getIdProducto() . "</td>
                                <td>" . $objproducto->getNombreProducto() . "</td>
                                <td>" . $objproducto->getIdCategoria() . "</td>
                                <td>" . $objproducto->getIdUsuario() . "</td>
                                <td>" . $objproducto->getDescripcion() . "</td>
                                <td>" . $objproducto->getPrecio() . "</td>
                                <td><img class='imagen-producto' src='" . $objproducto->getImagenURL() . "'
                                        alt='Imagen del producto' style='width:45px;height:70px;'></td>
                                <td>" . $objproducto->getTamano() . "</td>
                                <td>" . $objproducto->getStock() . "</td>
                                <td>" . $objproducto->getPromocion() . "</td>

                                <td>
                                    <form method='post' action='actualizarproductos'>
                                        <button type='submit' name='idproducto' value='" . $objproducto->getIdProducto() . "'
                                            name='actu' class='btn btn-outline-warning'>
                                            <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16'
                                                fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
                                                <path
                                                    d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z' />
                                                <path fill-rule='evenodd'
                                                    d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z' />
                                            </svg>
                                        </button>
                                    </form>
                                    <form method='post' style='display:inline;'>
                                        <button type='submit' name='eli' value='" . $objproducto->getIdProducto() . "'
                                            name='eli' class='btn btn-outline-danger'>
                                            <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16'
                                                fill='currentColor' class='bi bi-trash' viewBox='0 0 16 16'>
                                                <path
                                                    d='M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z' />
                                                <path
                                                    d='M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z' />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            ";
                            }
                            ?>

                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Modal -->
<div class="modal fade" id="addproducto" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel"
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
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" id="precio" name="precio" min="0.00" step="0.01" class="form-control"
                            placeholder="Ingrese el precio" required>

                    </div>

                    <div class="mb-3">
                        <label for="id_categoria" class="form-label">Categoría</label>
                        <select class="form-select" name="id_categoria" id="id_categoria" required>
                            <option value="" disabled selected>Seleccione una categoría</option>
                            <?php
                            foreach ($contoller_categoria->consulta() as $objcategorias) {
                                echo "<option value=" . $objcategorias->getIdCategoria() . ">" . $objcategorias->getNombre() . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="Descripción" class="form-label">Descripción</label>
                        <textarea id="Descripción" class="form-control" name="Descripción" rows="4"
                            placeholder="Ingrese una descripción"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="Stock" class="form-label">Stock</label>
                        <input type="number" id="Stock" name="Stock" class="form-control" placeholder="Ingrese el stock"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="Tamaño" class="form-label">Tamaño</label>
                        <select id="Tamaño" name="Tamaño" class="form-select">
                            <option value="" disabled selected>Seleccione un tamaño</option>
                            <option value="pequeño">Pequeño</option>
                            <option value="mediano">Mediano</option>
                            <option value="grande">Grande</option>
                            <option value="extra_grande">Extra Grande</option>
                        </select>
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
                            <span class="text-muted">Previsualización de imagen</span>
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


    <!-- Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1" role="dialog" aria-labelledby="messageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="messageModalLabel">Actualizar Categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" enctype="multipart/form-data" class="mt-3">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="id">ID</label>
                                <input type="text" id="id" name="idcate" readonly class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="nombre">Nombre</label>
                                <input type="text" id="nombre" name="Nombre" class="form-control"
                                    placeholder="Ingrese el nombre de la categoría">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label for="comentario">Comentario:</label><br>
                                <textarea id="comentario" class="form-control" name="comentario" rows="4"
                                    cols="500"></textarea>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" name="actu" class="btn btn-primary">Actualizar</button>
                </div>
                </form>
            </div>
        </div>
    </div>