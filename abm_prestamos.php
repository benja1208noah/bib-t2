<?php
session_start();
include_once("libreria/conexion.php");
include_once("libreria/prestamo.php");
include_once("libreria/libro.php");
include_once("libreria/socio.php");

// Solo admin puede
if (!isset($_SESSION['username']) || $_SESSION['rol'] != 'administrador') {
    header("Location: index.php");
    exit;
}

// Registrar préstamo
if (isset($_POST['guardar_prestamo'])) {
    $prestamo = new Prestamo();
    $prestamo->id_libro = $_POST['id_libro'];
    $prestamo->id_socio = $_POST['id_socio'];
    $prestamo->fecha_prestamo = date('Y-m-d');
    $prestamo->fecha_devolucion = null;
    $prestamo->devuelto = 0;
    $prestamo->guardar();
    header("Location: abm_prestamos.php");
    exit;
}

// Marcar devolución
if (isset($_GET['devolver'])) {
    $prestamo = new Prestamo($_GET['devolver']);
    $prestamo->fecha_devolucion = date('Y-m-d');
    $prestamo->devuelto = 1;
    $prestamo->guardar();
    header("Location: abm_prestamos.php");
    exit;
}

// Listado
$prestamos = Prestamo::listar();
$libros = Libro::listar();
$socios = Socio::listar();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Administrar Préstamos</title>
<link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
<script src="bootstrap/js/jquery-3.1.0.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</head>
<body class="container">

<h2>Administrar Préstamos</h2>

<!-- Formulario nuevo préstamo -->
<div class="panel panel-default">
    <div class="panel-heading"><strong>Registrar nuevo préstamo</strong></div>
    <div class="panel-body">
        <form method="POST">
            <div class="form-group">
                <label>Libro:</label>
                <select name="id_libro" class="form-control" required>
                    <option value="">-- Seleccione un libro --</option>
                    <?php foreach($libros as $l): ?>
                        <option value="<?= $l['id_libro'] ?>"><?= $l['Titulo'] ?> - <?= $l['Autor'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Socio:</label>
                <select name="id_socio" class="form-control" required>
                    <option value="">-- Seleccione un socio --</option>
                    <?php foreach($socios as $s): ?>
                        <option value="<?= $s['id_socio'] ?>"><?= $s['apellido'] ?>, <?= $s['nombre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="guardar_prestamo" class="btn btn-success">Registrar Préstamo</button>
        </form>
    </div>
</div>

<!-- Listado de préstamos -->
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Libro</th>
            <th>Socio</th>
            <th>Fecha Préstamo</th>
            <th>Fecha Devolución</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($prestamos as $p): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['Titulo'] ?></td>
            <td><?= $p['apellido'] ?>, <?= $p['nombre'] ?></td>
            <td><?= $p['fecha_prestamo'] ?></td>
            <td><?= $p['fecha_devolucion'] ?: '-' ?></td>
            <td><?= $p['devuelto'] ? 'Devuelto' : 'Prestado' ?></td>
            <td>
                <?php if(!$p['devuelto']): ?>
                    <a href="abm_prestamos.php?devolver=<?= $p['id'] ?>" class="btn btn-primary btn-sm">Marcar devolución</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
