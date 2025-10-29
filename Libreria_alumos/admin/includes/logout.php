<?php
require_once("sessions.php");//necesita las sesiones que esta a su mismo nivel
$sesion = new Sessions();//crea la sesion, instamcia de la clase sessions
$sesion->cerrarSesion();//ejecuta el metodo de cerrar sesion
header("Location: ../../login.php");//y nos redirige al login de la parte publica
//    ../para salir de includes y estaremos en admin  ../ volvemos a salir para estar en raiz y entramos en login
exit();
?>