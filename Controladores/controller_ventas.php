<?php

class controller_ventas extends conexion{



    public function agregar($ventas){
        $sql ="CALL `insertventas`(?,?,?,?)";
        $rs = $this->ejecutarSQL($sql, [$ventas->getIdUsuario(), $ventas->getTotal(),
        $ventas->getMetodoPago(), $ventas->getDireccion()]);

    }


    public function consultarporusuario($ventas){
        $sql="CALL `consulta_V`(?)";
        $rs = $this->ejecutarSQL($sql,[$ventas->getIdUsuario()]);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["id_venta"],
                    $fila["fecha"],
                    $fila["id_usuario"],
                    $fila["total"],
                    $fila["metodo_pago"],
                    $fila["dirreccion"]
                );
            }
        }    

       
        return $resultado;
    }


    public function consultargeneral(){
        $sql="SELECT * FROM consulventascorreo";
        $rs = $this->ejecutarSQL($sql);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["id_venta"],
                    $fila["fecha"],
                    $fila["email"],
                    $fila["total"],
                    $fila["metodo_pago"],
                    $fila["dirreccion"]
                );
            }
        }    

       
        return $resultado;
    }

    public function mes(){
        $sql="SELECT * FROM mes_v";
        $rs = $this->ejecutarSQL($sql);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["id_venta"],
                    $fila["fecha"],
                    $fila["email"],
                    $fila["total"],
                    $fila["metodo_pago"],
                    $fila["dirreccion"]
                );
            }
        }    

       
        return $resultado;
    }

    public function semana(){
        $sql="SELECT * FROM semana_v";
        $rs = $this->ejecutarSQL($sql);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["id_venta"],
                    $fila["fecha"],
                    $fila["email"],
                    $fila["total"],
                    $fila["metodo_pago"],
                    $fila["dirreccion"]
                );
            }
        }    

       
        return $resultado;
    }



    public function anio(){
        $sql="SELECT * FROM anio_ventas_v";
        $rs = $this->ejecutarSQL($sql);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["id_venta"],
                    $fila["fecha"],
                    $fila["email"],
                    $fila["total"],
                    $fila["metodo_pago"],
                    $fila["dirreccion"]
                );
            }
        }    

       
        return $resultado;
    }

    public function consultaventassemana(){
        $sql="SELECT * FROM semanaventas";
        $rs = $this->ejecutarSQL($sql);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["año"],
                    $fila["semana"],
                    $fila["total_ventas_semanales"]
                );
            }
        }    

       
        return $resultado;
    }

    public function consultaventasmes(){
        $sql="SELECT * FROM mesventa";
        $rs = $this->ejecutarSQL($sql);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["año"],
                    $fila["mes"],
                    $fila["total_ventas_mensuales"]
                );
            }
        }    

       
        return $resultado;
    }




    public function consultaventasaño(){
        $sql="SELECT * FROM anioventas";
        $rs = $this->ejecutarSQL($sql);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["año"],
                    $fila["total_anio"]
                );
            }
        }    

       
        return $resultado;
    }

    public function consultarporid($ventas){
        $sql="CALL `consulta_id_venta`(?)";
        $rs = $this->ejecutarSQL($sql,[$ventas->getIdVenta()]);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["id_venta"],
                    $fila["fecha"],
                    $fila["id_usuario"],
                    $fila["total"],
                    $fila["metodo_pago"],
                    $fila["dirreccion"]
                );
            }
        }    

       
        return $resultado;
    }


    public function  consultaventas($ventas){
        $sql="CALL `fechaventas`(?)";
        $rs = $this->ejecutarSQL($sql,[$ventas->getFecha()]);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["fecha"]
                );
            }
        }  
        return $resultado;
    }

    public function  consultaventasdia($ventas){
        $sql="CALL `fechaventas_v`(?)";
        $rs = $this->ejecutarSQL($sql,[$ventas->getFecha()]);
       
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new Venta (
                    $fila["id_venta"],
                    $fila["fecha"],
                    $fila["email"],
                    $fila["total"],
                    $fila["metodo_pago"],
                    $fila["dirreccion"]
                );
            }
        }  
        return $resultado;
    }
}

?>