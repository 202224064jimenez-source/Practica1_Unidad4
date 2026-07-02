<?php
session_start();

$nombre = $_POST['nombre'];
$departamento = $_POST['departamento'];
$categoria = $_POST['categoria'];
$descripcion = $_POST['descripcion'];

if (empty($descripcion)) {
    die("Error: Debes describir el problema.");
}

$numero_ticket = rand(1000, 9999);

$_SESSION['ticket_actual'] = array(
    "numero" => $numero_ticket,
    "nombre" => $nombre,
    "departamento" => $departamento,
    "categoria" => $categoria
);

header("Location: comprobante.php");
exit;
?>