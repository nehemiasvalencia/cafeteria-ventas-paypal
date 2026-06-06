<?php

class Contenido
{
    public function mostrar_contenido()
    {
        $pagina = "";
        $url = isset($_GET["url"]) ? $_GET["url"] : null;


        $url = explode("/", $url);

        switch ($url[0]) {
            case "login":
                $pagina = "Vistas/login.php";
                break;
            case "registro":
                $pagina = "Vistas/registro.php";
                break;
            case "carrito":
                $pagina = "Vistas/carrito/carrito.php";
                break;

            case "pago":
                $pagina = "Vistas/carrito/pagar.php";
                break;
            case "proce":
                $pagina = "Vistas/carrito/procesad.php";
                break;

            case "actualizarcantidad":
                $pagina = "Vistas/carrito/actualizar.php";
                break;
            case "pagadodinero":
                $pagina = "Vistas/carrito/pagadodinero.php";
                break;

            case "Inicio":
                $pagina = "Vistas/Admin/Ventas/info_ventas.php";
                break;
            case "Agregarc":
                $pagina = "Vistas/Admin/categorias/agregar.php";
                break;
            case "Agregarp":
                $pagina = "Vistas/Admin/Productos/agregar.php";
                break;
            case "actualizarproductos":
                $pagina = "Vistas/Admin/Productos/modificar.php";
                break;

            case "Perfil":
                $pagina = "Vistas/Admin/usuario/info.php";
                break;
            case "detalles":
                $pagina = "Vistas/Admin/ventas/detalles.php";
                break;

            case "mes":
                $pagina = "Vistas/Admin/ventas/mes.php";
                break;
            case "semana":
                $pagina = "Vistas/Admin/ventas/semana.php";
                break;

                case "anio":
                    $pagina = "Vistas/Admin/ventas/anio.php";
                    break;case "dia":
                        $pagina = "Vistas/Admin/ventas/dia.php";
                        break;



            case "Cliente":
                $pagina = "Vistas/Cliente/productos/inicio.php";
                break;


            case "Ajustes":
                $pagina = "Vistas/Cliente/usuario/info.php";
                break;

            case "verdetalles":
                $pagina = "Vistas/Cliente/ventas/verdetalles.php";
                break;


            case "Normal":
                $pagina = "Vistas/Visitante/Productos/productos.php";
                break;
            default:
                $pagina = "Vistas/e404.php";
                break;
        }


        return $pagina;
    }
}
