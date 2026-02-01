<?php require_once RUTA_APP.'/vistas/inc/header.php'; ?>
<?php
    if (isset($datos)){
        echo "<ul>";
        foreach ($datos['categorias'] as $categoria) {
            echo "<li>";
            echo "<a href='/mvc/categorias/categoria/". $categoria->codCat ."'>";
            echo $categoria->nombre;
            echo "</a>";
            echo "</li>";
        }
        echo "</ul>";
    }else{
        echo "No hay categorias";
    }
?>
<?php require_once RUTA_APP.'/vistas/inc/footer.php'; ?>