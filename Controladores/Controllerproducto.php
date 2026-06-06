<?php


class controller_producto  extends conexion
{

    public function agregar($producto)
    {
        $sql = "CALL insertProducto(?,?,?,?,?,?,?,?)";

        $rs = $this->ejecutarSQL($sql, [
            $producto->getIdCategoria(),
            $producto->getIdUsuario(),
            $producto->getNombreProducto(),
            $producto->getDescripcion(),
            $producto->getPrecio(),
            $producto->getImagenURL(),
            $producto->getTamano(),
            $producto->getStock()
        ]);

        
    }


    public function consulta(){
        $sql = "SELECT * FROM consultaproductos";

        $rs = $this->ejecutarSQL($sql);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new producto(
                    $fila["ID_Producto"],
                    $fila["nombre_categoria"],
                    $fila["nombre"],
                    $fila["Nombre_Producto"],
                    $fila["Descripción"],
                    $fila["Precio"],
                    $fila["Imagen_URL"],
                    $fila["Tamaño"],
                    $fila["Stock"],
                    $fila["Promoción"]
                );
            }
        }    
        return $resultado;
    }


    public function eliminar($producto){
        $sql="call deleteProducto(?)";
        $rs = $this->ejecutarSQL($sql, [$producto->getIdProducto()]);

    }
    
    public function consultaporid($producto){
        
        $sql = "CALL findproductoId(?)";
        $rs = $this->ejecutarSQL($sql, [$producto->getIdProducto()]);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new producto(
                    $fila["ID_Producto"],
                    $fila["nombre_categoria"],
                    $fila["nombre"],
                    $fila["Nombre_Producto"],
                    $fila["Descripción"],
                    $fila["Precio"],
                    $fila["Imagen_URL"],
                    $fila["Tamaño"],
                    $fila["Stock"],
                    $fila["Promoción"]
                );
            }
        }    
        return $resultado;

    }


    public function consultaporNombre($producto){
        
        $sql = "CALL `findproductosnombre`(?)";
        $rs = $this->ejecutarSQL($sql, [$producto->getNombreProducto()]);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new producto(
                    $fila["ID_Producto"],
                    $fila["ID_Categoria"],
                    $fila["ID_Usuario"],
                    $fila["Nombre_Producto"],
                    $fila["Descripción"],
                    $fila["Precio"],
                    $fila["Imagen_URL"],
                    $fila["Tamaño"],
                    $fila["Stock"],
                    $fila["Promoción"]
                );
            }
        }    
        return $resultado;

    }


    public function actualizar($producto)
    {
        $sql = "CALL ActuProducto(?,?,?,?,?,?,?,?,?,?)";

        $rs = $this->ejecutarSQL($sql, [
            $producto->getIdProducto(),
            $producto->getIdCategoria(),
            $producto->getIdUsuario(),
            $producto->getNombreProducto(),
            $producto->getDescripcion(),
            $producto->getPrecio(),
            $producto->getImagenURL(),
            $producto->getTamano(),
            $producto->getStock(),
            $producto->getPromocion()
        ]);

        
    }

}



?>