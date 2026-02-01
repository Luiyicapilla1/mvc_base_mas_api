<?php
namespace Cls\Mvc2app;

class Categoria
{
    private $bd;

    public function __construct()
    {
        $this->bd = new Db();
    }

    public function obtenerCategorias(){
        $this->bd->query("SELECT * FROM categorias");
        return $this->bd->registros();
    }

    public function obtenerCategoria($num_registro){
        $this->bd->query("SELECT * FROM categorias WHERE codCat = :id");
        $this->bd->bind(':id', $num_registro, \PDO::PARAM_INT);
        return $this->bd->registro();
    }
}