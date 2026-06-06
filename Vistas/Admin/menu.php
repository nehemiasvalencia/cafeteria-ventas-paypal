<?php

$usuario = new Usuario();
$contoller_usuario = new controller_usuario();

$id;
$nombre;
$apellido;
$correo = "";
if (isset($_SESSION["usuario"])) {

    $correo = $_SESSION["usuario"];
}

$usuario->setEmail($correo);

$img="";
foreach ($contoller_usuario->findUsuariogmail($usuario) as $objusuario) {

    $id = $objusuario->getId();
    $nombre = $objusuario->getNombre();
    $apellido = $objusuario->getApellido();
    $img = $objusuario->getImagenURL();
}

?>
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3 boton" href="<?php echo URL; ?>Inicio">Cafeteria Mazapan</a>
    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i
            class="fas fa-bars"></i></button>
    <!-- Navbar Search-->
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
        <div class="input-group">
            <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..."
                aria-describedby="btnNavbarSearch" />
            <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <!-- Navbar-->
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4 boton">
        <li class="nav-item dropdown">
          
        <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img class="img-profile rounded-circle" src="<?php echo $img ?>" alt="Perfil">
                        </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="Perfil">Perfil</a></li>
                <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                <li>
                    <hr class="dropdown-divider" />
                </li>
                <li><a class="dropdown-item" href="<?php echo URL; ?>deslogueo.php">Cerrar Sesion</a></li>
            </ul>
        </li>
    </ul>
</nav>
<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark boton" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Core</div>
                    <a class="nav-link boton" href="Inicio">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>

                    <a class="nav-link collapsed boton" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProductos"
                        aria-expanded="false" aria-controls="collapseProductos">
                        <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                        Productos
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse boton" id="collapseProductos" aria-labelledby="headingOne"
                        data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="<?php echo URL; ?>Agregarp">Agregar</a>
                        </nav>
                    </div>

                    <a class="nav-link collapsed boton" href="#" data-bs-toggle="collapse"
                        data-bs-target="#collapseCategorias    " aria-expanded="false"
                        aria-controls="collapseOtrosProductos">
                        <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                        Categorias
                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                    </a>
                    <div class="collapse boton" id="collapseCategorias" aria-labelledby="headingOne"
                        data-bs-parent="#sidenavAccordion">
                        <nav class="sb-sidenav-menu-nested nav">
                            <a class="nav-link" href="<?php echo URL; ?>Agregarc">Agregar</a>
                        </nav>
                    </div>





                </div>
            </div>
            <div class="sb-sidenav-footer boton">
                <div class="small">Inicio session: <?php echo $nombre," ", $apellido?> </div>
                Bienvenido
            </div>
        </nav>
    </div>
    <div id="layoutSidenav_content">
        <main>
            <?php
            $mostrar = new Contenido();
            require_once($mostrar->mostrar_contenido());
            ?>
        </main>
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">

                </div>
            </div>
        </footer>
    </div>
</div>