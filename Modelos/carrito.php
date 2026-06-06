<?php

class carrito {
    private $id_carrito;
    private $id_producto;
    private $id_usuario;
    private $cantidad;
    private $precio;
    // Constructor
    public function __construct($id_carrito="",$id_producto="", $id_usuario="", $cantidad="",$precio="") {
        $this->id_carrito = $id_carrito;
        $this->id_producto = $id_producto;
        $this->id_usuario = $id_usuario;
        $this->cantidad = $cantidad;
        $this->precio = $precio;
    }

    // Getters
    public function getIdCarrito() {
        return $this->id_carrito;
    }

    public function getIdProducto() {
        return $this->id_producto;
    }

    public function getIdUsuario() {
        return $this->id_usuario;
    }

    public function getCantidad() {
        return $this->cantidad;
    }

    public function getPrecio() {
        return $this->precio;
    }

    // Setters
    public function setIdCarrito($id_carrito) {
        $this->id_carrito = $id_carrito;
    }

    public function setIdProducto($id_producto) {
        $this->id_producto = $id_producto;
    }

    public function setIdUsuario($id_usuario) {
        $this->id_usuario = $id_usuario;
    }

    public function setCantidad($cantidad) {
        $this->cantidad = $cantidad;
    }

    public function setPrecio($precio) {
        $this->precio = $precio;
    }

   
}
?>