<?php require_once RUTA_APP.'/vistas/inc/header.php'; ?>
<?php
if (isset($datos)){
    echo "<table>";
    echo "<tr>";
    echo "<th>";
    echo "<td>nombre</td>";
    echo "<td>acciones</td>";
    echo "</th>";
    echo "</tr>";
    foreach ($datos as $producto) {
        echo "<tr>";
        echo "<td>";
        echo $producto['nombre'];
        echo "</td>";
        echo "<td>";
        echo "
        <form action='/mvc/carrito/addCarrito' method='post'>
        <input type='hidden' name='id' value='".$producto['codProd']."'>
        <input type='number' name='cantidad'>
        <input type='submit' value='Agregar'>
        </form>
        ";
        echo "</td>";
    }
    echo "</table>";
}else{
    echo "No hay Productos";
}
?>
<?php require_once RUTA_APP.'/vistas/inc/footer.php'; ?>
