<?php


class controller_usuario extends conexion{


    public function login($usuario) {
        $sql = "CALL login(?, ?)";
    
        $rs = $this->ejecutarSQL($sql, [$usuario->getEmail(), $usuario->getContra()]);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new usuario(
                    $fila["id"],
                    $fila["nombre"],
                    $fila["apellido"],
                    $fila["email"],
                    $fila["contra"],
                    $fila["telefono"],
                    $fila["rol"],
                    $fila["Estado"]
                );
            }
        }    
        return $resultado;
    }

    public function insertar($usuario){
        $sql = "CALL inserusuario(?,?,?,?,?)";

        $rs = $this->ejecutarSQL($sql, [$usuario->getNombre(), $usuario->getApellido(),
                                        $usuario->getEmail(), $usuario->getContra(),
                                         $usuario->getTelefono()]);


    }


    public function consulta(){
        $sql = "SELECT * FROM consulta";

        $rs = $this->ejecutarSQL($sql);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new usuario(
                    $fila["id"],
                    $fila["nombre"],
                    $fila["apellido"],
                    $fila["email"],
                    $fila["contra"],
                    $fila["telefono"],
                    $fila["rol"],
                    $fila["Estado"]
                );
            }
        }    
        return $resultado;
    }



    public function findUsuariogmail($usuario) {
        $sql = "CALL findUsuariosEmail(?)";
    
        
        $rs = $this->ejecutarSQL($sql, [$usuario->getEmail()]);
        
        $resultado = array();
    
        if ($rs) {
            while ($fila = $rs->fetch_assoc()) {
                $resultado[] = new usuario(
                    $fila["id"],
                    $fila["nombre"],
                    $fila["apellido"],
                    $fila["email"],
                    $fila["contra"],
                    $fila["telefono"],
                    $fila["rol"],
                    $fila["Estado"],
                    $fila["img"]
                );
            }
        }    
        return $resultado;
    }


    public function actualizarimg($usuario) {
        $sql = "CALL ActualizarUsuario(?, ?, ?, ?, ?, ?, ?)";
    
        
        
        
        $rs = $this->ejecutarSQL($sql, [$usuario->getId(),$usuario->getNombre(), $usuario->getApellido(),
         $usuario->getContra(),$usuario->getTelefono(),
         $usuario->getEmail(),$usuario->getImagenURL()
         ]);

        

    }

}

?>