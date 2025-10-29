<?php
require_once "./admin/includes/crudLibros.php";
$libroObj = new Libros();

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Librería Online</title>
    <!--meter en las cabeceras el cdn que llama a bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include("menu.php"); ?> <!-- menu de navegacion navbar -->
    <main class="col-md-9">
        <?php 
        //si se ha pulsado en una categoria en la url aparecera por ejemplo index.php?cat=2
        if (isset($_GET['cat'])){  //si en la url aparece cat(nombre parametro) hago esto:
            $libros = $libroObj->getByCategoria($_GET['cat']);// Eso envía ese número (1 o 2 o 3...) a tu función getByCategoria(). todo lo que va por URL se recoger con GET
            //$libros contendrá todos los libros cuya columna id_categoria sea 1, es decir, los de la categoría “Ficción”.
            echo "<h3>Libros de la categoría seleccionada</h3><div class='row'>";
        }else{ //si no se ha pulsado ninguna categoria aparece lo inicial que son las novedades y los mas populares
            $librosPop = $libroObj->getPopulares();
            $librosNew = $libroObj -> getRecientes();
            echo "<h3>Libros más populares</h3><div class='row'>";
            $libros = $librosPop;
        }
        ?>
        <?php foreach ($libros as $libro) : ?>
            <div class="col-md-3 text-center mb-4">
                <a href="libro.php?id=<?= $libro['id_libro'] ?>"> <!--Este href nos llevaria a ver las caracteristicas de cada libro  -->
                    <!--si no aparece la imagen por lo menos que ponga en alt el titulo del libro. alt es texto alternativo -->
                    <img src="portadas/<?=$libro['portada'] ?>" class="img-fluid" alt="<?=$libro['titulo']?>">
                </a>
                <p><?=$libro['titulo']?></p>
            </div>
        <?php endforeach ?>    
        </div>

        <?php if (!isset($_GET['cat'])) : ?> <!-- si no esta seteada nuestra variable cat  mostramos las novedades-->
            <h3>Novedades</h3>
            <div class="row">
                <?php foreach ($librosNew as $libro) : ?>
                    <div class="col-md-3 text-center mb-4">
                        <a href="libro.php?id=<?= $libro['id_libro'] ?>"> <!--Este href nos llevaria a ver las caracteristicas de cada libro  -->
                            <img src="portadas/<?= $libro['portada'] ?>" class="img-fluid" alt="<?= $libro['titulo'] ?>">
                        </a>
                        <p><?= $libro['titulo'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?> 
    </main>   
    <?php include("footer.php"); ?> 
</body>
</html>    
 

