<?php

class controllercarrito extends conexion{

     public function agregar($carrito) {
        $sql = "CALL InsertCarrito(?,?,?)";
        $rs = $this->ejecutarSQL($sql, [$carrito->getIdProducto(), $carrito->getIdUsuario(),$carrito->getPrecio()]);

    }

    public function consultarporusuario($carrito) {
        $sql = "CALL findproductousuario(?)";
        $rs = $this->ejecutarSQL($sql, [$carrito->getIdUsuario()]);

        $resultado = array();
        
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                
                $resultado[] = new producto(
                    $fila["ID_Producto"],
                    $fila["cantidad"],
                    $fila["ID_Usuario"],
                    $fila["Nombre_Producto"],
                    $fila["Descripción"],
                    $fila["Precio"],
                    $fila["Imagen_URL"],
                    $fila["Tamaño"],
                    $fila["Promoción"],
                    $fila["id_carrito"]
                );

                
            }
        }    
        return $resultado;

    }

    public function eliminar($carrito){
        $sql="call deletecarrito(?)";
        $rs = $this->ejecutarSQL($sql, [$carrito->getIdCarrito()]);

    }  


    public function actualizarCantidad($carrito){
        $sql="call actualizarcarrito(?,?,?)";
        $rs = $this->ejecutarSQL($sql, [$carrito->getIdCarrito(),$carrito->getCantidad(),$carrito->getPrecio()]);
    }
 


}


?>