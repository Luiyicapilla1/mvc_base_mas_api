<?php
namespace Cls\Mvc2app;

class Categorias extends Controlador
{
    private $modelo2;
    public function __construct()
    {
        $this->modelo = $this->modelo('categoria');
        $this->modelo2 = $this->modelo('producto');
    }

    public function index()
    {
        $categorias_modelo = $this->modelo->obtenerCategorias();
        $datos = [
            'categorias' => $categorias_modelo
        ];
        $this->vista('paginas/categorias-list', $datos);
    }

    public function indexApi()
    {
        $data = file_get_contents('http://localhost/mvc/apiproductos/productos');
        $formated_data = json_decode($data, true);

        $this->vista('paginas/productos', $formated_data);
    }

    public function categoria($id){
        session_start();
        print_r($_SESSION);
        $categoria_modelo = $this->modelo->obtenerCategoria($id);
        $productos_modelo = $this->modelo2->obtenerProductosById($categoria_modelo->codCat);
        $datos = [
            'categorias' => $categoria_modelo,
            'productos' => $productos_modelo
        ];
        $this->vista('paginas/productos', $datos);
    }
}