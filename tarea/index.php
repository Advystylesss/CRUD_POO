<?php
require_once "crud.php";

$crud = new Crud();
$lista = $crud->obtenerProductos();

$editar = null;
if (isset($_GET["editar"])) {
    $editar = $crud->obtenerProdxId($_GET["editar"]);
}

$crud->cerrar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario - inventariodb</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Inventario de Articulos</h2>

<form action="procesar.php" method="POST">
    <?php if ($editar): ?>
        <input type="hidden" name="id" value="<?= $editar["idproducto"] ?>">
        <input type="hidden" name="accion" value="actualizar">
    <?php else: ?>
        <input type="hidden" name="accion" value="guardar">
    <?php endif; ?>

    <label>Descripcion</label>
    <input type="text" name="descripcion" value="<?= $editar ? $editar["descripcion"] : "" ?>" required>

    <label>Fecha de adquisicion</label>
    <input type="date" name="fecha_adquisicion" value="<?= $editar ? $editar["fecha_adquisicion"] : "" ?>" required>

    <label>Cantidad</label>
    <input type="number" name="cantidad" value="<?= $editar ? $editar["cantidad"] : "" ?>" required>

    <label>Precio</label>
    <input type="number" step="0.01" name="precio" value="<?= $editar ? $editar["precio"] : "" ?>" required>

    <button type="submit"><?= $editar ? "Actualizar" : "Guardar" ?></button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Descripcion</th>
        <th>Fecha adquisicion</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Total</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($lista as $item): ?>
    <tr>
        <td><?= $item["idproducto"] ?></td>
        <td><?= $item["descripcion"] ?></td>
        <td><?= $item["fecha_adquisicion"] ?></td>
        <td><?= $item["cantidad"] ?></td>
        <td><?= $item["precio"] ?></td>
        <td><?= $item["total"] ?></td>
        <td>
            <a class="accion" href="index.php?editar=<?= $item["idproducto"] ?>">Editar</a>
            <a class="accion eliminar" href="procesar.php?eliminar=<?= $item["idproducto"] ?>" onclick="return confirm('Eliminar este articulo?')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>