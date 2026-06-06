<?php

class controller_categorias extends conexion{

    public function agregar($categorias){
        
        $sql = "CALL insercategorias(?,?)";

        $rs = $this->ejecutarSQL($sql, [$categorias->getNombre(), $categorias->getDescripcion()]);

    }

    public function consulta(){
        $sql = "SELECT * FROM consultacategorias";

        $rs = $this->ejecutarSQL($sql);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new categoria(
                    $fila["id_categoria"],
                    $fila["nombre_categoria"],
                    $fila["descripcion"],
                    
                );
            }
        }    
        return $resultado;
    }
    

    
    public function eliminar($categorias){
        $sql="call deleteCategoria(?)";
        $rs = $this->ejecutarSQL($sql, [$categorias->getIdCategoria()]);

    }   


    
    public function consultaporid($categorias){
        
        $sql = "CALL consultaIdCategoria(?)";
        $rs = $this->ejecutarSQL($sql, [$categorias->getIdCategoria()]);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new categoria(
                    $fila["id_categoria"],
                    $fila["nombre_categoria"],
                    $fila["descripcion"],
                    
                );
            }
        }    
        return $resultado;

    }

    public function actualizar($categorias){
        $sql = "CALL actucategoria(?, ?, ?)";
        $rs = $this->ejecutarSQL($sql, [
        $categorias->getIdCategoria(),
        $categorias->getNombre(),
        $categorias->getDescripcion()
        ]);
     }

}

?>