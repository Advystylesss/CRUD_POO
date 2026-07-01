<?php

class Articulo {

    public $id;
    public $descripcion;
    public $fecha_adquisicion;
    public $cantidad;
    public $precio;
    public $total;

    public function __construct($id, $descripcion, $fecha_adquisicion, $cantidad, $precio) {
        $this->id = $id;
        $this->descripcion = $descripcion;
        $this->fecha_adquisicion = $fecha_adquisicion;
        $this->cantidad = $cantidad;
        $this->precio = $precio;
        $this->total = $this->total();
    }

    public function total() {
        return $this->cantidad * $this->precio; 
    }
}