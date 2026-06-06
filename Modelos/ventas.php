<?php

class Venta {
    private $id_venta;
    private $fecha;
    private $id_usuario;
    private $total;
    private $metodo_pago;
    private $direccion;


    public function __construct($id_venta = "",$fecha="", $id_usuario="", $total="", $metodo_pago="", $direccion="") {
        $this->id_venta = $id_venta;
        $this->fecha = $fecha;
        $this->id_usuario = $id_usuario;
        $this->total = $total;
        $this->metodo_pago = $metodo_pago;
        $this->direccion = $direccion;
    }

    // Getters
    public function getIdVenta() {
        return $this->id_venta;
    }

    public function getFecha() {
        return $this->fecha;
    }

    public function getIdUsuario() {
        return $this->id_usuario;
    }

    public function getTotal() {
        return $this->total;
    }

    public function getMetodoPago() {
        return $this->metodo_pago;
    }
    
    public function getDireccion() {
        return $this->direccion;
    }
    // Setters
    public function setIdVenta($id_venta) {
        $this->id_venta = $id_venta;
    }

    public function setFecha($fecha) {
        $this->fecha = $fecha;
    }

    public function setIdUsuario($id_usuario) {
        $this->id_usuario = $id_usuario;
    }

    public function setTotal($total) {
        $this->total = $total;
    }

    public function setMetodoPago($metodo_pago) {
        $this->metodo_pago = $metodo_pago;
    }
    
    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }
}
?>
