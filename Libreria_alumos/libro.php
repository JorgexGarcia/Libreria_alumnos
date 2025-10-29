<?php
require_once "./admin/includes/crudLibros.php";
$libroObj =  new Libros();

if(isset($_GET['id'])){//si en index.php me han clikado un libro le digo en el href que ponga el id aqui lo recojo.si en la url aparece id:
    $id = $_GET['id'];
    $libroObj ->sumarVisita($id); //esto suma la visita y ya está, llamo a la funcion que se sumaba sola
    $libro = $libroObj -> getLibroById($id); //y este tiene toda la informacion del libro que hemos clikado
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include("menu.php"); ?>

<main class="col-md-9">
    <a href="index.php" class="btn btn-secondary mb-3">Volver</a>

    <div class="row">
        <div class="col-md-4">
            <img src="portadas/<?=$libro['portada']?>" alt="yo_julia" class="img-fluid">
        </div>
        <div class="col-md-8">
            <h2><?=$libro['titulo']?></h2>
            <p><strong>Autor:</strong><?=$libro['autor']?></p>
            <p><strong>Categoría:</strong><?=$libro['categoria']?></p>
            <p><strong>Precio:</strong><?=$libro['precio']?></p>
            <p><strong>Visitas:</strong><?=$libro['visitas']?></p>
            <p><strong>Fecha de alta:</strong><?=$libro['fecha']?></p> 
        </div>
    </div>
    <?php include("footer.php"); ?>
