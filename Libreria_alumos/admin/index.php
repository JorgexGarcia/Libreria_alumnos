
<?php
require_once("./includes/sessions.php");
$sesion = new Sessions();
 //este trozo de if nos echa si la sesion esta cerrada. que no pueda entrar nadie a la parte privada
if (!$sesion->comprobarSesion()) {
    header("Location: ../login.php");
    exit();
}
 
$usuario = $_SESSION['usuario'];
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("./menu.php"); ?>

<!-- Contenido principal centrado -->
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4">Bienvenido al panel de administración</h2>
            <!-- para que se vea cuando entran al login y accede que se vea tu nombre y apellido como bienvenida -->
            <p>Hola, <strong><?=$usuario['nombre']?> y <?=$usuario['apellidos']?></strong>. Has accedido correctamente al área privada.</p>
        </div>
    </div>
</div>

<?php include("./footer.php"); ?>
