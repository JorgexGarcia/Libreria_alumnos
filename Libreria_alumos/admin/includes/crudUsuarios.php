<?php
// lo segundo es:
//IMPORTAR LA CONEXION DESDE database.php
require_once("database.php"); // Incluye el archivo donde está definida la clase Connection (la que maneja la conexión con MySQL).
//en este caso database.php y ponemos solo database.php xq estan al mismo nivel ambos archivos

class Usuarios { //Define una clase llamada Categorias.
    public function showUsuarios() {  //Declara un método público para recuperar todas las categorías de la base de datos.
        
        try { //y catch Se usa para manejar errores sin que la aplicación se detenga si hay problemas de conexión o consulta.
            $sqlConnection = new Connection(); //Crea una nueva instancia de la clase de conexión
            $mySQL = $sqlConnection->getConnection(); //Llama al método que devuelve un objeto mysqli ya conectado a la base de datos.

            $sql = "SELECT * FROM usuarios";//Define la consulta SQL para obtener todas las filas de la tabla categorias.
            $result = $mySQL->query($sql); // Ejecuta la consulta y guarda el resultado.

            $sqlConnection->closeConnection($mySQL);//Cierra la conexión con la base de datos cuando termina.

            return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];//Devuelve todas las filas como un array asociativo(clave = nombre de la columna).
            //EN TODAS CONSULTAS SELECT usaremos fetch_all
        } catch (Exception $e) {
            return []; //Si ocurre un error, devuelve un array vacío.
        }
    }

    public function getById($id){
        $db = new Connection();
    $conn = $db->getConnection();

    $sql = "SELECT * FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $db->closeConnection($conn);

    return $result->fetch_assoc();


    }

    public function insertarUsuario($nombre,$apellidos,$email,$username,$password){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "INSERT INTO usuarios(nombre,apellidos,email,username,password) VALUES (?,?,?,?,?)";//nombre campo de la tabla
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("sssss",$nombre,$apellidos,$email,$username,$password);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }

    public function actualizarUsuario($id,$nombre,$apellidos,$email,$username){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "UPDATE usuarios SET nombre= ?, apellidos= ?,email = ?,username= ? WHERE id = ? ";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("ssssi",$nombre,$apellidos,$email,$username,$id);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }

    public function actualizarPassword($id,$password){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "UPDATE usuarios SET password= ? WHERE id = ? ";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("si",$password,$id);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }

     public function eliminarUsuario($id){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "DELETE FROM usuarios WHERE id = ? ";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("i",$id);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }
}
