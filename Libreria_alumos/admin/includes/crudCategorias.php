<?php
// lo segundo es:
//IMPORTAR LA CONEXION DESDE database.php
require_once("database.php"); // Incluye el archivo donde está definida la clase Connection (la que maneja la conexión con MySQL).
//en este caso database.php y ponemos solo database.php xq estan al mismo nivel ambos archivos

class Categorias { //Define una clase llamada Categorias.
    public function showCategorias() {  //Declara un método público para recuperar todas las categorías de la base de datos.
        
        try { //y catch Se usa para manejar errores sin que la aplicación se detenga si hay problemas de conexión o consulta.
            $sqlConnection = new Connection(); //Crea una nueva instancia de la clase de conexión
            $mySQL = $sqlConnection->getConnection(); //Llama al método que devuelve un objeto mysqli ya conectado a la base de datos.

            $sql = "SELECT * FROM categorias";//Define la consulta SQL para obtener todas las filas de la tabla categorias.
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

    $sql = "SELECT * FROM categorias WHERE id_categoria = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $db->closeConnection($conn);

    return $result->fetch_assoc();


    }

    public function insertarCategoria($nombre){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "INSERT INTO categorias(categoria) VALUES (?)";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("s",$nombre);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }

    public function actualizarCategoria($id,$nombre){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "UPDATE categorias SET categoria = ? WHERE id_categoria = ? ";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("si",$nombre,$id);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }

     public function eliminarCategoria($id){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "DELETE FROM categorias WHERE id_categoria = ? ";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("i",$id);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }
}

//IMPORTANTE: (MYSQLI_ASSOC) : []; es la forma en la que quiero traerme el array si no array vacio
//MYSQLI_ASSOC ---> Array asociativo (las claves son los nombres de las columnas)   $fila['nombre']

//MYSQLI_NUM --->🔢 Array numérico (las claves son índices 0, 1, 2...)   $fila[0] 
//se usa a veces por rendimiento o cuando no necesitas los nombres de las columnas.

//MYSQLI_BOTH ---> Array mixto (tiene tanto claves numéricas como asociativas)   $fila[0] o $fila['nombre']
//no se suele usar mucho en la práctica.
?>