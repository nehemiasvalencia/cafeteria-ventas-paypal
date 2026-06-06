<?php

class Usuario {

    private $id;
    private $nombre;
    private $apellido;
    private $email;
    private $contra;
    private $telefono;
    private $rol;
    private $estado;
    private $imagenURL;

    // Constructor
    public function __construct($id = "", $nombre= "", $apellido= "", $email= "", $contra= "", $telefono= "", $rol="",$estado="",$imagenURL = "") {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->email = $email;
        $this->contra = $contra;
        $this->telefono = $telefono;
        $this->rol = $rol;
        $this->estado = $estado;
        $this->imagenURL = $imagenURL;

        
    }

    // Getters y Setters
    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getApellido() {
        return $this->apellido;
    }

    public function setApellido($apellido) {
        $this->apellido = $apellido;
    }

    public function getEmail() {
        return $this->email;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function getContra() {
        return $this->contra;
    }

    public function setContra($contra) {
        $this->contra = $contra;
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function setTelefono($telefono) {
        $this->telefono = $telefono;
    }

    public function getRol() {
        return $this->rol;
    }

    public function setRol($rol) {
        $this->rol = $rol;
    }

    public function getEstado() {
        return $this->estado;
    }

    public function setEstado($estado) {
        $this->estado   = $estado;
    }


    public function getImagenURL()
    {
        return $this->imagenURL;
    }

    public function setImagenURL($imagenURL)
    {
        $this->imagenURL = $imagenURL;
    }
}

?>
