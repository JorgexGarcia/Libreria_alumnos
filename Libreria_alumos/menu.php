<?php
// Importar clase para llamar a las funciones de categorías
//require_once para que no generre ningun error si esta abierto en otro sitio
//donde estamos ahora mismo en menu, está en raiz ---> ./ significa “desde donde estoy ahora”
require_once "./admin/includes/crudCategorias.php"; //raiz/admin/includes/hasta llegar donde esta crudCategorias

// Instanciar clase Categorias
$categoriaObj = new Categorias(); //creas un objeto $categoriaObj, Luego llamas a su método showCategorias(), que hace la consulta SELECT .

// Llamar al método que muestra todas las categorías
$categorias = $categoriaObj->showCategorias();
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <img src="logo.png" alt="Logo" height="40">
        </a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contacto</a></li>
            <li class="nav-item"><a class="nav-link" href="login.php">Acceso privado</a></li>
        </ul>
    </div>
</nav>

<div class="container-fluid mt-4">
    <div class="row">
        <!-- Menú lateral de categorías -->
        <aside class="col-md-3">
            <h4>Categorías</h4>
            <ul class="list-group">
                <?php foreach ($categorias as $categoria_item) : ?> <!-- me traigo todas las filas de la tabla categorias  -->
                    <li class="list-group-item">

                             <!--explico la linea del href para yo entenderlo -->
                            <?php //<?= $categoria_item['id_categoria'] → muestra el número del ID en la URL. 
                            //index.php?cat=2
                            //y ahí podrás usar ese cat=2 para filtrar libros por categoría en index.php. 
                            //El parámetro ?cat=... solo se envía cuando el usuario hace clic en el enlace
                            //si el usuario no hace click en ninguna seguirá siendo simplemente index.php 
                            //Y por tanto, en tu index.php $_GET['cat'] no existirá.?>

                
                        <a href="index.php?cat=<?= $categoria_item['id_categoria']  ?>" class="text-decoration-none">
                            <?= $categoria_item['categoria'] ?> <!--pero  muestro solo el nombre de la categoria -->
                        </a>
                    </li>
                <?php endforeach ?>
            </ul>
        </aside>
    </div>
</div>


                <!--
<div class="container-fluid mt-4">
    <div class="row">
     
        <aside class="col-md-3">
            <h4>Categorías</h4>
            <ul class="list-group">
                <li class="list-group-item"><a href="index.php" class="text-decoration-none">Categoria 1</a></li>
                <li class="list-group-item"><a href="index.php" class="text-decoration-none">Categoria 1</a></li>
                <li class="list-group-item"><a href="index.php" class="text-decoration-none">Categoria 1</a></li>
                <li class="list-group-item"><a href="index.php" class="text-decoration-none">Categoria 1</a></li>
                <li class="list-group-item"><a href="index.php" class="text-decoration-none">Categoria 1</a></li>
            </ul>
        </aside>
    </div>
</div>
 -->