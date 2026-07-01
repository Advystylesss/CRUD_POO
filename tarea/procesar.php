<?php

require_once "crud.php";

$crud = new Crud();

if (isset($_POST["accion"])) {

    if ($_POST["accion"] == "guardar") {
        $articulo = new Articulo(
            null,
            $_POST["descripcion"],
            $_POST["fecha_adquisicion"],
            $_POST["cantidad"],
            $_POST["precio"]
        );
        $crud->guardar($articulo);
    }

    if ($_POST["accion"] == "actualizar") {
        $articulo = new Articulo(
            $_POST["id"],
            $_POST["descripcion"],
            $_POST["fecha_adquisicion"],
            $_POST["cantidad"],
            $_POST["precio"]
        );
        $crud->actualizar($articulo);
    }

    $crud->cerrar();
    header("Location: index.php");
    exit;
}

if (isset($_GET["eliminar"])) {
    $crud->eliminar($_GET["eliminar"]);
    $crud->cerrar();
    header("Location: index.php");
    exit;
}