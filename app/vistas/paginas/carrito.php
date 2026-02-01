<?php require_once RUTA_APP.'/vistas/inc/header.php'; ?>
<?php
if (isset($datos)){
    echo "<table>";
    foreach ($datos as $producto) {
        echo "<tr>";
        echo "<td>";
        echo $producto['producto']->nombre;
        echo "</td>";
        echo "<td>";
        echo $producto['cantidad'];
        echo "</td>";
        echo "</tr>";
    }
    echo "</table>";
}else{
    echo "No hay categorias";
}
?>
<?php require_once RUTA_APP.'/vistas/inc/footer.php'; ?>