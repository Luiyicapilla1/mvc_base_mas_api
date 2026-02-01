<?php
namespace Cls\Mvc2app;
class Carrito extends Controlador
{
    private $modelo_pedidos;
    private $modelo_pedidos_productos;
    public function __construct()
    {
        $this->modelo = $this->modelo('producto');
        $this->modelo_pedidos = $this->modelo('pedido');
        $this->modelo_pedidos_productos = $this->modelo('pedidosProducto');
    }

    public function index(){
        session_start();
        foreach ($_SESSION['carrito'] as $key => $value) {
            $producto = $this->modelo->obtenerProductoById($key);
            $data[$key] = [
                "producto" => $producto,
                "cantidad" => $value
            ];
        }
        $this->vista("paginas/carrito", $data);
    }

    public function addCarrito(){
        session_start();
        if (!isset($_SESSION['carrito'])){
            $_SESSION['carrito'] = array();
        }
        $_SESSION['carrito'][$_POST['id']] += $_POST['cantidad'];
        header('location:/mvc/categorias/categoria/' . $_POST['categoria']);
    }

    public function transacction(){
        session_start();
        $_SESSION['user'] = '1';
        if (isset($_SESSION['carrito'])){
            $this->modelo_pedidos->create();
            $ultimo_pedido = $this->modelo_pedidos->getLastPedido();
            $this->modelo_pedidos_productos->create($ultimo_pedido->codPed, $_SESSION['carrito']);
        }
    }
}
