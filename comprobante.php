<?php
session_start();

if (!isset($_SESSION['ticket_actual'])) {
    header("Location: index.php");
    exit;
}

$ticket = $_SESSION['ticket_actual'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Ticket</title>
</head>
<body>

<h2>Ticket generado correctamente</h2>

<p>
Se ha generado el Ticket #<?php echo $ticket['numero']; ?>.
El equipo de soporte atenderá la falla de 
<?php echo $ticket['categoria']; ?> reportada por 
<?php echo $ticket['nombre']; ?> del departamento de 
<?php echo $ticket['departamento']; ?>.
</p>

<a href="cerrar.php">Cerrar ticket</a>

</body>
</html>