<?php
require_once "Articulo.php";
require_once "conexion.php";

class Crud extends Conexion {

    public function __construct() {
        $this->conexion();
    }

    public function guardar(Articulo $producto) {
        $sql = "INSERT INTO articulo (descripcion, fecha_adquisicion, cantidad, precio, total)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssidd",
            $producto->descripcion,
            $producto->fecha_adquisicion,
            $producto->cantidad,
            $producto->precio,
            $producto->total
        );
        return $stmt->execute();
    }

    public function actualizar(Articulo $producto) {
        $sql = "UPDATE articulo
                SET descripcion = ?, fecha_adquisicion = ?, cantidad = ?, precio = ?, total = ?
                WHERE idproducto = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssiddi",
            $producto->descripcion,
            $producto->fecha_adquisicion,
            $producto->cantidad,
            $producto->precio,
            $producto->total,
            $producto->id
        );
        return $stmt->execute();
    }

    public function eliminar($id) {
        $sql = "DELETE FROM articulo WHERE idproducto = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function obtenerProductos() {
        $sql = "SELECT * FROM articulo ORDER BY idproducto DESC";
        $resultado = $this->conn->query($sql);
        $lista = [];
        while ($fila = $resultado->fetch_assoc()) {
            $lista[] = $fila;
        }
        return $lista;
    }

    public function obtenerProdxId($id) {
        $sql = "SELECT * FROM articulo WHERE idproducto = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}