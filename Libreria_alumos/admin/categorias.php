<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("./includes/sessions.php");
require_once("./includes/crudCategorias.php");

//se crea un objeto de la clase sessions para verificar si el usuario tiene sesion activa, si no, manda al usu a login
$sesion = new Sessions();
if(!$sesion ->comprobarSesion()){
    header("Location: ../login.php");
    exit();
}
//crear objeto de categorias
$categoriaObj = new Categorias();

//listar todas las categorias para cargar en la tabla 
$listaCategorias= $categoriaObj -> showCategorias();

//obtener accion segun los parametros que vengan por la URL
$accion = $_GET['accion'] ?? null;
$id = $_GET['id'] ?? null;
$mensaje = "";

//eliminar. si le dan a eliminar y se pasa un id se elimina la categoria correspondiente de la base de datos
//mediante el método eliminarCategoria de la clase categorias
if($accion ==="eliminar" && $id){
    $categoriaObj -> eliminarCategoria($id);
    $mensaje = "Categoria eliminada correctamente";
    //redireccion a categorias.php
    header("location:categorias.php");
    exit();
}

//rellenar el value del formulario(vacio o con la categoria si aaccion es editar)
//array categoria con la clave 'categoria' y su valor nada
$categoria = ['categoria' => ''];// si no entra en vacio para que pase y no salte error (si pulsamos en crear)
if($accion === "editar" && $id){ //aqui solo entra si vamos a editar
    $categoria = $categoriaObj -> getById($id); //obtenermos toda la informacion de categoria 1 x ejemplo
}

//procesar form(añadir o editar categ) si la accion es crear o editar, se prepara form con los datos de la categoria
//(si es necesario). y permite crear o actualizar la categoria en la base de datos
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre = $_POST['categoria']; //name del formulario del campo categoria
    if($accion === "crear"){
        $categoriaObj ->insertarCategoria($nombre);
    }elseif($accion === "editar" && $id){
        $categoriaObj -> actualizarCategoria($id,$nombre);
    }
    //redirección y cuando insertemos o editemos que se recargue la propia pagina  
    //tras el formulario a categorias.php para evitar el reenvío de formularios
    //y mantener la navegación fluida 
    header("location:categorias.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Categorías</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include("./menu.php"); ?>

    <!-- Contenedor principal -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <main class="col-md-10">
                <h2>Categorías</h2>

                <!-- Mostrar mensaje si la categoria fue eliminada -->
                 <?php if ($mensaje): ?>
                    <div class="alert alert-success"><?= $mensaje ?></div>
                <?php endif; ?>

                <!-- Botón para añadir nueva categoría -->
                <a href="categorias.php?accion=crear" class="btn btn-success mb-3">
                Añadir nueva categoría
                </a>

                <!-- Tabla para listar las categorías -->
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nombre de la categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>

                <!-- Mostrar todas las categorías -->
                        <?php foreach($listaCategorias as $cat) : ?>
                        <tr>
                            <td><?= $cat['categoria']?></td>
                            <td>
                                 <!-- Botones de editar y eliminar categorías -->
                                <a href="categorias.php?accion=editar&id=<?=$cat['id_categoria']?>" class="btn btn-sm btn-primary">Editar</a>
                                <a href="categorias.php?accion=eliminar&id=<?=$cat['id_categoria']?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                    </tbody>
                </table>

                <?php if ($accion === "crear" || ($accion === "editar" && $id)): ?>
                    <!-- Título dependiendo de si se está creando o editando -->
                    <h3><?= $accion === "crear" ? "Nueva categoría" : "Editar categoría" ?></h3>
                    <!-- Formulario para ingresar el nombre de la categoría -->
                    <form method="post" class="mb-4" style="max-width: 400px;">
                        <div class="mb-2">
                            <label class="form-label">Nombre de la categoría:</label>
                            <input type="text" name="categoria" class="form-control" value="<?= htmlspecialchars($categoria['categoria']) ?>" required>
                        </div>
                        <!-- Botones para guardar o cancelar -->
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="categorias.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                <?php endif; ?>
                    
            </main>
        </div>
    </div>

    <?php include("./footer.php"); ?>
</body>
</html> 