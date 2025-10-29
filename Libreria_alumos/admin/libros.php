<?php 
//incluir archivos necesarios
require_once("./includes/sessions.php");
require_once("./includes/crudCategorias.php");
require_once("./includes/crudLibros.php");

//crear objeto de sesion y verificar si el usuario está autenticado
$sesion = new Sessions();
if(!$sesion ->comprobarSesion()){
    header("Location: ../login.php");
    exit();
}

//crear objetos de Libros Y Categorias
$categoriaObj = new Categorias();
//listar todas las categorias para cargar en la tabla 
$listaCategorias= $categoriaObj -> showCategorias();

$libroObj = new Libros();
$listaLibros = $libroObj ->getAll(); //para rellenar la tabla



//obtener accion e ID de la categoria desde la  URL
$accion = $_GET['accion'] ?? null;
$id = $_GET['id'] ?? null;
$mensaje = "";
$carpetaPortadas = '../portadas/';//carpeta que contiene las portadas
$portadaFinal = null;


//eliminar. si le dan a eliminar y se pasa un id se elimina el libro correspondiente de la base de datos
//mediante el método eliminarLibro de la clase Libro

if($accion ==="eliminar" && $id){
    // --- INICIO bloque borrar imagen del servidor ---
    // Antes de eliminar el libro de la base de datos,
    // obtenemos su información para saber qué portada tiene.
    $libroParaEliminar= $libroObj -> getLibroById($id);
     // Si el libro tiene una portada y el archivo existe, la borramos del servidor.
    if ($libroParaEliminar && !empty($libroParaEliminar['portada'])) {
        $rutaPortada = $carpetaPortadas . basename($libroParaEliminar['portada']);
        if (is_file($rutaPortada)) {
            unlink($rutaPortada); // elimina la imagen físicamente del directorio ../portadas/
        }
    }
    // --- FIN bloque borrar imagen del servidor ---

    $libroObj->eliminarLibro($id);
    $mensaje = "Libro eliminado correctamente";

    // Redirección tras eliminar
    header("location:libros.php");
    exit();
}


//rellenar el value del formulario (vacio o con el libro si accion es editar)
if($accion === 'crear' || ($accion=== 'editar' && $id)){
    if($accion === 'crear'){
        $libros = [
            'titulo' => '',
            'autor' => '',
            'precio' => '',
            'fecha' => date('Y-m-d'),//fecha de hoy
            'visitas' => '',
            'portada' => '',
            'id_categoria' => ''
        ];
    }
    if($accion === "editar" && $id){ //aparece rellenado con los datos del libro
        $libros= $libroObj->getLibroById($id);
        $libros['fecha'] = date('Y-m-d', strtotime($libros['fecha']));
        
    }
}



//procesar form(añadir o editar libro) si la accion es crear o editar, se prepara form con los datos del libro
//(si es necesario). y permite crear o actualizar el libro en la base de datos.
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $titulo = $_POST['titulo']; //name del formulario 
    $autor = $_POST['autor'];
    $precio = $_POST['precio'];
    $id_categoria = $_POST['categoria'];
    $fecha = $_POST['fecha'];
    $portadaActual = $_POST['portada_actual'] ?? ''; //  nombre actual (si existe)
    
if (isset($_FILES['portada']) && $_FILES['portada']['name'] != '') {
        $nombreImagen = $_FILES['portada']['name'];
        $rutaTemporal = $_FILES['portada']['tmp_name'];
        $rutaDestino = $carpetaPortadas . $nombreImagen;
        $ext_permitidas = ['jpg','jpeg','gif','png'];
        $ext = strtolower(pathinfo($nombreImagen, PATHINFO_EXTENSION));
        if (!in_array($ext, $ext_permitidas)) {
            die("Formato de imagen no permitido. Solo JPG, JPEG, PNG o GIF.");
        }
        if (file_exists($rutaDestino)) {
            unlink($rutaDestino);
        }
        if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
            if (!empty($portadaActual) && $portadaActual != $nombreImagen) {
                $rutaAnterior = $carpetaPortadas . $portadaActual;
                if (file_exists($rutaAnterior)) {
                    unlink($rutaAnterior);
                }
            }
            $portadaFinal = $nombreImagen;
        } else {
            die("Error al mover la imagen a la carpeta portadas.");
        }
    } else {
         if (!empty($portadaActual)) {
        $portadaFinal = $portadaActual;
    } else {
        $portadaFinal = 'sin_portada.jpg';
    }
    }
    if ($accion == 'crear') {
        $libroObj->insertarLibro($titulo, $autor, $id_categoria, $precio, $fecha, $portadaFinal);
    } elseif ($accion == 'editar' && $id) {
        $libroObj->actualizarLibro($id, $titulo, $autor, $id_categoria, $precio, $fecha, $portadaFinal);
    }
    header("Location: libros.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Libros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include("./menu.php"); ?>

    <!-- Contenedor principal -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <main class="col-md-10">
                <h2>Libros</h2>
                 <!-- boton para añadir un  nuevo libro -->
                <a href="libros.php?accion=crear" class="btn btn-success mb-3">Añadir nuevo libro</a>

                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Fecha</th>
                            <th>Portada</th>
                            <th>Acciones</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($listaLibros as $libro) : ?> <!-- cuidado con $libro, aqui podemos xq no lo machaca -->
                        <tr>
                            <td><?=$libro['titulo']?></td>
                            <td><?=$libro['autor']?></td>
                            <td><?=$libro['categoria']?></td>
                            <td><?=$libro['precio']?></td>
                            <td><?= date("d-m-Y", strtotime($libro['fecha']))?></td>
                            <td><?=$libro['portada']?></td>
                            <td>
                                <a href="libros.php?accion=editar&id=<?=$libro['id_libro']?>" class="btn btn-sm btn-primary">Editar</a>
                                <a href="libros.php?accion=eliminar&id=<?=$libro['id_libro']?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar el libro?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach ?>
                        
                    </tbody>
                </table>

                <?php if ($accion === "crear" || ($accion === "editar" && $id)): ?>
                    <!-- Título dependiendo de si se está creando o editando -->
                    <h3><?= $accion === "crear" ? "Nuevo libro" : "Editar libro" ?></h3>
                
                    <form method="post" enctype="multipart/form-data" class="mb-4" style="max-width: 400px;">
                        <div class="mb-2">
                            <label class="form-label">Titulo:</label>
                            <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($libros['titulo']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Autor:</label>
                            <input type="text" name="autor" class="form-control" value="<?= htmlspecialchars($libros['autor']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Categoría:</label>
                            <select name="categoria" class="form-select">
                            <?php foreach($listaCategorias as $cat): ?>
                                <option value=" <?= $cat['id_categoria'] ?>" <?= $cat['id_categoria'] == $libros ['id_categoria'] ? 'selected' : '' ?> >
                            <!--selected hace que ponga en el select la primera opcion la categoria del libro que hemos clikado y no abajo del todo -->
                                    <?= $cat['categoria'] ?>
                                </option>
                                <?php endforeach ?>   
                                </select> 
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Precio:</label>
                            <input type="text" name="precio" class="form-control" 
                            value="<?= htmlspecialchars($libros['precio']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Fecha:</label>
                            <input type="date" name="fecha" class="form-control" 
                            value="<?= htmlspecialchars($libros['fecha']) ?>" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Portada:</label>
                            <?php if (!empty($libros['portada'])): ?> 
                            <input type="text" name="portada" class="form-control" 
                            value="<?= htmlspecialchars($libros['portada']) ?>" >
                            <?php endif; ?>
                            <input type="file" name="portada" class="form-control"> 
                            <input type="hidden" name="portada_actual" 
                            value="<?= htmlspecialchars($libros['portada'] ?? '') ?>"> 
                        </div>
                        <!-- Botones para guardar o cancelar -->
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="libros.php" class="btn btn-secondary">Cancelar</a>
                    </form>
                <?php endif; ?>
                    
            </main>
        </div>
    </div>

<?php include("./footer.php"); ?>
</body>
</html>
