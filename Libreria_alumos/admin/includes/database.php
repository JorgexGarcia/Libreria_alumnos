<?php
// LO PRIMERO ESTO. CREAR LA CONEXION A LA BASE DE DATOS
//Se conecta a una base de datos MySQL usando MySQLi.
class Connection {

    private $host = "localhost"; //ponemos "localhost"; xq estamos en remoto, y en local tambien
    //pero si no pondremos el nombre del servidor donde esta la base de datos.
    private $user = "mariamunoz_libreria_prueba"; // En remoto El usuario que te dio el hosting(phpmyadmin) "mariamunoz_libreria_prueba"; // Usuario por defecto en local "root";
    private $pass = "Miremire88.*"; //en retmoto la que pongas "Miremire88.*"; //en local  Contraseña vacía normalmente en XAMPP/MAMP ""; 
    private $dbname = "mariamunoz_libreria_prueba"; // Nombre de tu base de datos local "mariamunoz_libreria_prueba";

    public function getConnection() {
        $conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if ($conn->connect_error) {
            die("Error de conexión: " . $conn->connect_error);
        }

        $conn->set_charset("utf8");
        return $conn;
    }

    public function closeConnection($conn) {
        $conn->close();
    }
}

?>