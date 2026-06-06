<?php
$idProducto = isset($_POST['idproducto']) ? $_POST['idproducto'] : null;


$producto = new producto();
$categoria = new categoria();
$usuario = new Usuario();
$contoller_categoria = new controller_categorias();
$controller_producto = new controller_producto();
$contoller_usuario = new controller_usuario();



$producto->setIdProducto($idProducto);

$id;
$nombre;
$categoria;
$descripcion;
$precio;
$img;
$tamaño;
$stock;
$promocion;

foreach ($controller_producto->consultaporid($producto) as $objproducto) {
    $id = $objproducto->getIdProducto();
    $nombre = $objproducto->getNombreProducto();
    $categoria = $objproducto->getIdCategoria();
    $descripcion = $objproducto->getDescripcion();
    $precio = $objproducto->getPrecio();
    $img = $objproducto->getImagenURL();
    $tamaño = $objproducto->getTamano();
    $stock = $objproducto->getStock();
    $promocion = $objproducto->getPromocion();
}

$correo;
$idusuario;

if (isset($_SESSION["usuario"])) {

    $correo = $_SESSION["usuario"];
}

$usuario->setEmail($correo);


foreach ($contoller_usuario->findUsuariogmail($usuario) as $objusuario) {

    $idusuario = $objusuario->getId();
}


if (isset($_POST['modificar'])) {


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
        } else {
            $imagen = $_POST["h"];
        }
    } else {
        $imagen = $imagen = $_POST["h"];
    }


    $id_pro = $_POST["ID_Producto"];
    $categoria = $_POST["id_categoria"];
    $usuario = $_POST["usuario"];
    $nom_producto = $_POST["Nombre"];
    $descripcion = $_POST["Descripción"];
    $precio = $_POST["precio"];
    $tamaño = $_POST["Tamaño"];
    $stock = $_POST["Stock"];
    $promocion = $_POST["Promoción"];


    $producto->setIdProducto($id_pro);
    $producto->setIdCategoria($categoria);
    $producto->setIdUsuario($usuario);
    $producto->setNombreProducto($nom_producto);
    $producto->setDescripcion($descripcion);
    $producto->setPrecio($precio);
    $producto->setImagenURL($imagen);
    $producto->setTamano($tamaño);
    $producto->setStock($stock);
    $producto->setPromocion($promocion);




    $controller_producto->actualizar($producto);

    $producto->setIdProducto($id_pro);


    foreach ($controller_producto->consultaporid($producto) as $objproducto) {
        $id = $objproducto->getIdProducto();
        $nombre = $objproducto->getNombreProducto();
        $categoria = $objproducto->getIdCategoria();
        $descripcion = $objproducto->getDescripcion();
        $precio = $objproducto->getPrecio();
        $img = $objproducto->getImagenURL();
        $tamaño = $objproducto->getTamano();
        $stock = $objproducto->getStock();
        $promocion = $objproducto->getPromocion();
    }
}

?>

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="container">
                <strong>Modificar información del producto</strong>
            </div>
            <form method="post" enctype="multipart/form-data" class="mt-3">
                <div class="row">

                    <input type="text" id="nombre_producto" name="usuario"
                        value="<?php echo isset($idusuario) ? $idusuario : ''; ?>" class="form-control"
                        placeholder="Ingrese el nombre del producto" style="display: none;">

                    <input type="text" id="nombre_producto" name="h"
                        value="<?php echo isset($img) ? $img : ''; ?>" class="form-control"
                        placeholder="Ingrese el nombre del producto" style="display: none;">


                    <div class="col-md-4">
                        <label for="imagen_url">Imagen del Producto</label>

                        <div>
                            <img src="<?php echo isset($img) ? $img : ''; ?>"" alt=" Imagen del producto"
                                class="img-thumbnail" style="max-width: 100%; max-height: 200px;">
                        </div>
                        <input type="file" id="imageInput" name="image" accept="image/*" class="form-control mt-2">

                        <div class="image-preview mt-3" id="imagePreview"
                            style="border: 1px dashed #ccc; padding: 10px; border-radius: 5px; width: 350px; height: 290px; overflow: hidden;">
                            <img id="previewImage" src="" alt="Previsualización de imagen"
                                style="width: 100%; height: 190px; object-fit: contain; display: none;" />
                            <span class="text-muted">Previsualización de imagen la nueva imagen</span>
                        </div>


                    </div>

                    <!-- Columna derecha para los demás campos -->
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="id_producto">ID Producto</label>
                                <input type="text" id="id_producto" name="ID_Producto"
                                    value="<?php echo isset($id) ? $id : ''; ?>" readonly class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="nombre_producto">Nombre Producto</label>
                                <input type="text" id="nombre_producto" name="Nombre"
                                    value="<?php echo isset($nombre) ? $nombre : ''; ?>" class="form-control"
                                    placeholder="Ingrese el nombre del producto">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="nombre_categoria">Categoría</label>
                                <select class="form-select" name="id_categoria" id="id_categoria" required>
                                    <option value="" disabled>Seleccione una
                                        categoría</option>

                                    <?php
                                    foreach ($contoller_categoria->consulta() as $objcategorias) {
                                        // Verificar si la categoría es la seleccionada
                                        $selected = ($objcategorias->getNombre() == $categoria) ? 'selected' : '';
                                        echo "<option value='" . $objcategorias->getIdCategoria() . "' $selected>" . $objcategorias->getNombre() . "</option>";
                                    }
                                    ?>

                                </select>

                            </div>
                            <div class="col-md-6">
                                <label for="tamaño">Tamaño</label>
                                <select id="Tamaño" name="Tamaño" class="form-select" required>
                                    <option value="" disabled
                                        <?php echo !isset($tamaño) || $tamaño === '' ? 'selected' : ''; ?>>Seleccione un
                                        tamaño</option>
                                    <option value="pequeño"
                                        <?php echo isset($tamaño) && $tamaño === 'pequeño' ? 'selected' : ''; ?>>Pequeño
                                    </option>
                                    <option value="mediano"
                                        <?php echo isset($tamaño) && $tamaño === 'mediano' ? 'selected' : ''; ?>>Mediano
                                    </option>
                                    <option value="grande"
                                        <?php echo isset($tamaño) && $tamaño === 'grande' ? 'selected' : ''; ?>>Grande
                                    </option>
                                    <option value="extra_grande"
                                        <?php echo isset($tamaño) && $tamaño === 'extra_grande' ? 'selected' : ''; ?>>
                                        Extra Grande</option>
                                </select>

                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="promocion">Promoción</label>
                                <input type="text" id="promocion" name="Promoción"
                                    value="<?php echo isset($promocion) ? $promocion : ''; ?>" class="form-control"
                                    placeholder="Ingrese la promoción">
                            </div>
                            <div class="col-md-6">
                                <label for="precio">Precio</label>
                                <input type="number" id="precio" name="precio"
                                    value="<?php echo isset($precio) ? $precio : ''; ?>" class="form-control"
                                    placeholder="Ingrese el precio">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col-md-6">
                                <label for="stock">Stock</label>
                                <input type="number" id="stock" name="Stock"
                                    value="<?php echo isset($stock) ? $stock : ''; ?>" class="form-control"
                                    placeholder="Ingrese el stock">
                            </div>
                            <div class="col-md-6">
                                <label for="descripcion">Descripción</label>
                                <textarea id="descripcion" name="Descripción" class="form-control"
                                    placeholder="Ingrese la descripción"><?php echo isset($descripcion) ? $descripcion : ''; ?></textarea>
                            </div>
                        </div>



                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button type="submit" name="modificar" class="btn btn-primary">Modificar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>