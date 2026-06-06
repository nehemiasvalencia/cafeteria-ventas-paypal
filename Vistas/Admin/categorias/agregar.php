<?php

$categoria = new categoria();
$contoller_categoria = new controller_categorias();




if (isset($_POST['agregar'])) {
    $Nombre = $_POST["Nombre"];
    $comentario = $_POST["comentario"];

    $categoria->setNombre($Nombre);
    $categoria->setDescripcion($comentario);
    $contoller_categoria->agregar($categoria);
} else if (isset($_POST['eli'])) {
    $id = $_POST["eli"];
    $categoria->setIdCategoria($id);

    $contoller_categoria->eliminar($categoria);
} else if (isset($_POST['actu'])) {

    $ids = $_POST["idcate"];
    $Nombre = $_POST["Nombre"];
    $comentario = $_POST["comentario"];



    $categoria->setIdCategoria($ids);
    $categoria->setNombre($Nombre);
    $categoria->setDescripcion($comentario);

    $contoller_categoria->actualizar($categoria);
}



?>


<div class="container-fluid mt-5">
    <div class="row">
        <!-- Columna para el formulario -->
        <div class="col-sm-12 col-md-5 mb-3">
            <div class="container1">
                <strong>Agregar nuevas categorías de productos</strong>
            </div>
            <form method="post" enctype="multipart/form-data" class="mt-3">
                <div class="row">
                    <div class="col-12">
                        <label for="apellido">Nombre</label>
                        <input type="text" id="apellido" name="Nombre" class="form-control"
                            placeholder="Ingrese el nombre de la categoría de boletos">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <label for="comentario">Comentario:</label>
                        <textarea id="comentario" class="form-control" name="comentario" rows="4" cols="50"></textarea>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" name="agregar" class="btn btn-primary">Agregar</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Columna para la tabla -->
        <div class="col-sm-12 col-md-7">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Consulta de categorías
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Nombre</th>
                                <th>Descripcion</th>
                                <th>Acciones</th>

                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>id</th>

                                <th>Nombre</th>
                                <th>Descripcion</th>
                                <th>Acciones</th>

                            </tr>
                        </tfoot>
                        <tbody>
                            <?php
                            foreach ($contoller_categoria->consulta() as $objcategorias) {
                                echo "
                            <tr>
                                <td>" . $objcategorias->getIdCategoria() . "</td>
                                <td>" . $objcategorias->getNombre() . "</td>
                                <td>" . $objcategorias->getDescripcion() . "</td>
                                <td>

                                    <button type='button' id='loadScriptBtn' class='btn btn-outline-warning'
                                        data-bs-toggle='modal' data-bs-target='#messageModal'
                                        data-id='" . $objcategorias->getIdCategoria() . "'
                                        data-nombre='" . htmlspecialchars($objcategorias->getNombre()) . "'
                                        data-comentario='" . htmlspecialchars($objcategorias->getDescripcion()) . "'>
                                        <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16'
                                            fill='currentColor' class='bi bi-pencil-square' viewBox='0 0 16 16'>
                                            <path
                                                d='M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z' />
                                            <path fill-rule='evenodd'
                                                d='M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z' />
                                        </svg>
                                    </button>
                                    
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





