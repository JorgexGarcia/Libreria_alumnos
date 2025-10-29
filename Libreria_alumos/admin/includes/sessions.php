<?php
require_once("database.php");
 
class Sessions {
    public function comprobarCredenciales($username, $password) {
        $db = new Connection();
        $conn = $db->getConnection();
        //Aquí le dices a la base de datos:  
        //“Tráeme la fila del usuario con ese nombre.”
        //Y guardas toda su información (incluido el password en forma de hash) en $usuario.
 
        $sql = "SELECT * FROM usuarios WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
 
        $usuario = $result->fetch_assoc();
        $db->closeConnection($conn);
 
        if ($usuario && password_verify($password, $usuario['password'])) {
            return $usuario;
            //$password → es la contraseña que el usuario acaba de escribir en el formulario.
            //$usuario['password'] → es el hash almacenado en la base de datos.
            //password_verify() se encarga de hacer esto:
                //1.Hashea la contraseña introducida con el mismo método.
                //2.La compara con el hash guardado.
                //3. Devuelve true si coinciden → contraseña correcta.
                //  Devuelve false si no → contraseña incorrecta.

        }
        return null;
    }

    //registro de entrada y salida en archivo actividad.log
    private function log($user) {
        $username = $user['username'];
        $fecha = date("d-m-Y H:i:sa");
        $registro = "[$fecha]: $username ha iniciado sesion en el sistema. \n";
       // $registro = "[$fecha]: $username ha cerrado sesion en el sistema. \n";

        $file= "./logs/actividad.log";
        $fp = fopen($file,"a");
        fwrite($fp,$registro);
        fclose($fp);
    }


        //Esto inicia la sesión y guarda al usuario en $_SESSION, 
        //para que puedas saber en otras páginas que ya ha iniciado sesión.
    public function crearSesion($usuario) {//esta funcion tiene toda la informacion del usuario toda la fila
        session_start();
        $_SESSION['usuario'] = $usuario;
        $this->log($usuario);

    }
        //Si existe $_SESSION['usuario'], significa que hay alguien logueado.
    public function comprobarSesion() {
        session_start();
        return isset($_SESSION['usuario']);
    }
        //Esto borra la sesión y el usuario vuelve a estar “desconectado”.
    public function cerrarSesion() {
        session_start();
       // $usuario = $_SESSION['usuario'];
       // $this.log($usuario);
        session_destroy();
    }
}
?>