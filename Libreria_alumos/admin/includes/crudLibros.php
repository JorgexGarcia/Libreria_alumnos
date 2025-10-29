<?php

//LO TERCERO
require_once "database.php";

class Libros
{
    public function getPopulares($limit = 4)
    {
        $db = new Connection();// Crear conexión con la base de datos
        $conn = $db->getConnection();

        // Consulta preparada para obtener los libros más populares
        $sql = "SELECT * FROM libros ORDER BY visitas DESC LIMIT ? "; //en la tabla libros tenemos un campo visitas de tipo numerico

        //esta es la primera funcion que se ejecuta
        //cuando hacemos consultas preparadas viene variable statement hacemos un prpepare de sql
        $stmt = $conn->prepare($sql);// Preparar la sentencia
        $stmt->bind_param("i", $limit);// Enlazar el parámetro (i = integer) . A stmt le asignamos metodo bind param que es 
        //para asociar tipo de dato y valor
        //a cada uno de los marcadores que nos vengan (se puede llamar marcadores o ?) en este caso la consulta ?
        //me devuelve un int por eso ponemos "i", y la variable que va a tener almacenado el valor que tiene que
        // ser de tipo integer $limit
        $stmt->execute(); // Ejecutar la consulta

        
        $result = $stmt->get_result();// Obtener el resultado. 
        //Del objeto $stmt, accede a su método get_result() y guarda lo que devuelve en $result”.

        
        $db->closeConnection($conn);// Cerrar la conexión.a nuestra base de datos le asignamos metodo close con la variable
        //que lleva la conexion que es $conn y hacemos la devolución con return

        // Devolver todas las filas como array asociativo o [] si no hay resultados
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getRecientes($limit = 4)
    {
        $db = new Connection();
        $conn = $db->getConnection();

        // Consulta preparada para obtener los 4 libros más recientes
        $sql = "SELECT * FROM libros ORDER BY fecha DESC LIMIT ? "; 
        //prepare() + bind_param() → protección contra inyecciones SQL
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);//bind_param() significa literalmente “vincular parámetros”.
        //Su función es decirle a MySQL:
        //“Este ? que pusimos en la consulta, lo vas a reemplazar por esta variable, y además te digo de qué tipo es.”
        $stmt->execute(); 

        $result = $stmt->get_result();
        
        $db->closeConnection($conn);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        //es como: condición ? valor_si_true : valor_si_false;
        //$result ? Comprueba si $result existe y no es false (es decir, si la consulta se ejecutó bien y hay un resultado).
        //Si $result es válido, accede a su método fetch_all() y convierte todas las filas en un array asociativo.
        //Si $result es falso o no hay resultados, devuelve simplemente un array vacío.
    }

    
    public function getByCategoria($id_categoria)
    {
        $db = new Connection();
        $conn = $db->getConnection();

        // Consulta preparada para obtener los libros según la categoria
        $sql = "SELECT * FROM libros WHERE id_categoria = ? "; 
   
        $stmt = $conn->prepare($sql);//cogemos la onexion y la preparamos, y le decimos la consulta que queremos preparar($sql)
        $stmt->bind_param("i", $id_categoria);
        $stmt->execute(); 

        $result = $stmt->get_result();
        
        $db->closeConnection($conn);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        //fetch_all() → Trae todas las filas a la vez (rápido y fácil).

        //fetch_assoc() → Trae una fila cada vez (tienes que usarlo en un while).
    }

        public function getLibroById($id) {
        $db = new Connection();
        $conn = $db->getConnection();
        //libros.* significa “todas las columnas de la tabla libros” (por ejemplo: titulo, portada, autor, precio… todas).
        //categorias.categoria significa “y además dame la columna categoria de la tabla categorias”.
        //Los datos principales los vas a buscar en la tabla libros* ”.
        //left joi..:Une la tabla libros con la tabla categorias para que también me des el nombre de la categoría”.
        //LEFT JOIN = une las dos tablas aunque no haya coincidencia (si un libro no tiene categoría, igual aparece con NULL).
        //ON libros.id_categoria = categorias.id_categoria = indica cómo se relacionan las dos tablas → por el campo id_categoria.
        //Sin este JOIN, solo verías el número de categoría (1, 2…) pero no el nombre (“Ficción”, “Infantil”...).
        //WHERE id_libro = ?: Y solo quiero el libro cuyo id_libro sea igual a un valor específico.”
        //El ? es un marcador: no es un número fijo, sino un valor que le daremos desde PHP más adelante (por ejemplo, el ID que llega en la URL).
   
        $sql = "SELECT libros.*, categorias.categoria FROM libros  
                LEFT JOIN categorias ON libros.id_categoria = categorias.id_categoria  
                WHERE id_libro = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
   
        $db->closeConnection($conn);
        return $result ? $result->fetch_assoc() : null; //solo nos trae 1 libro por eso no se pone fetchall
    }

    public function getAll() { //obetener todos los libros
        $db = new Connection();
        $conn = $db->getConnection();
      
   
        $sql = "SELECT libros.*, categorias.categoria FROM libros  
                LEFT JOIN categorias ON libros.id_categoria = categorias.id_categoria  
                ORDER BY titulo ASC";
        $result = $conn->query($sql);
        $db->closeConnection($conn);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : []; //nos trae todos los libro por eso pone fetchall
    }
 
    public function sumarVisita($id) {
        $db = new Connection();
        $conn = $db->getConnection();
   
        $sql = "UPDATE libros SET visitas = visitas + 1 WHERE id_libro = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
   
        $db->closeConnection($conn);
    }
        //insertar un nuevo libro
     public function insertarLibro($titulo,$autor,$id_categoria,$precio,$fecha,$portada){
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "INSERT INTO libros(titulo,autor,id_categoria,precio,fecha,portada,visitas)
        VALUES (?,?,?,?,?,?,0)";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("ssidss",$titulo,$autor,$id_categoria,$precio,$fecha,$portada);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }

    public function actualizarLibro($id,$titulo,$autor,$id_categoria,$precio,$fecha,$portada){ //editar libro ya existente
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "UPDATE libros SET titulo = ?, autor = ?, id_categoria = ?, precio= ?, fecha = ?,portada = ? WHERE id_libro = ? ";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("ssidssi",$titulo,$autor,$id_categoria,$precio,$fecha,$portada,$id);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }

     public function eliminarLibro($id){ //eliminar libro
        $db = new Connection();
        $conn = $db -> getConnection();

        $sql= "DELETE FROM libros WHERE id_libro = ? ";
        $stmt =$conn -> prepare($sql);
        $stmt ->bind_param("i",$id);
        $stmt ->execute();

        $db ->closeConnection($conn);

    }
 
}

?>
