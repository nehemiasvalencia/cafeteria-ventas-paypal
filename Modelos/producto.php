<?php

class producto
{

    private $idProducto;
    private $idCategoria;
    private $idUsuario;
    private $nombreProducto;
    private $descripcion;
    private $precio;
    private $imagenURL;
    private $tamano;
    private $stock;
    private $promocion;

    public function __construct($idProducto = 0, $idCategoria = 0, $idUsuario = 0, $nombreProducto = "", $descripcion = "", $precio = 0.0, $imagenURL = "", $tamano = "", $stock = 0, $promocion = 0.0)
    {
        $this->idProducto = $idProducto;
        $this->idCategoria = $idCategoria;
        $this->idUsuario = $idUsuario;
        $this->nombreProducto = $nombreProducto;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->imagenURL = $imagenURL;
        $this->tamano = $tamano;
        $this->stock = $stock;
        $this->promocion = $promocion;
    }

    // Métodos getter
    public function getIdProducto()
    {
        return $this->idProducto;
    }

    public function getIdCategoria()
    {
        return $this->idCategoria;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function getNombreProducto()
    {
        return $this->nombreProducto;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getImagenURL()
    {
        return $this->imagenURL;
    }

    public function getTamano()
    {
        return $this->tamano;
    }

    public function getStock()
    {
        return $this->stock;
    }

    public function getPromocion()
    {
        return $this->promocion;
    }

    // Métodos setter
    public function setIdProducto($idProducto)
    {
        $this->idProducto = $idProducto;
    }

    public function setIdCategoria($idCategoria)
    {
        $this->idCategoria = $idCategoria;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }

    public function setNombreProducto($nombreProducto)
    {
        $this->nombreProducto = $nombreProducto;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
    }

    public function setImagenURL($imagenURL)
    {
        $this->imagenURL = $imagenURL;
    }

    public function setTamano($tamano)
    {
        $this->tamano = $tamano;
    }

    public function setStock($stock)
    {
        $this->stock = $stock;
    }

    public function setPromocion($promocion)
    {
        $this->promocion = $promocion;
    }
}
