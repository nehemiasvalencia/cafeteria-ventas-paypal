<?php 


class controller_detalles_venta extends conexion{

    public function consultaporventa($detalles){
        $sql = "CALL `consultar_d_v`(?)";
        $rs = $this->ejecutarSQL($sql,[$detalles->getIdVenta()]);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Detalles_venta (
                    $fila["id_detalle"],
                    $fila["id_venta"],
                    $fila["producto"],
                    $fila["cantidad"],
                    $fila["precio_unitario"]
                );
            }
        }    

       
        return $resultado;
    }
}

?>