<?php 



class Detalles_venta{

    
    private $id_detalle;
    private $id_venta;
    private $producto;
    private $cantidad;
    private $precio_unitario;


    public function __construct($id_detalle = "",$id_venta="", $producto="", $cantidad="", $precio_unitario="") {
        $this->id_detalle = $id_detalle;
        $this->id_venta = $id_venta;
        $this->producto = $producto;
        $this->cantidad = $cantidad;
        $this->precio_unitario = $precio_unitario;
    }

    // Getters
    
    public function getId_detalle() {
        return $this->id_detalle;
    }
    public function getIdVenta() {
        return $this->id_venta;
    }
    public function getProducto() {
        return $this->producto;
    }

    public function getCantidad() {
        return $this->cantidad;
    }

    public function getPrecio_Unitario() {
        return $this->precio_unitario;
    }

    
    // Setters
    public function setId_detalle($id_detalle) {
        $this->id_detalle = $id_detalle;
    }

    public function setIdVenta($id_venta) {
        $this->id_venta = $id_venta;
    }

    public function setProducto($producto) {
        $this->producto = $producto;
    }

    public function setCantidad($cantidad) {
        $this->cantidad = $cantidad;
    }

    public function setPrecio_Unitario($precio_unitario) {
        $this->precio_unitario = $precio_unitario;
    }

}


?>