<?php

class Conexion {

    private $host = "localhost";
    private $user = "root";
    private $pass = "admin";
    private $db = "inventariodb";
    protected $conn;

    public function conexion() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
    }

    public function cerrar() {
        $this->conn->close();
    }
}