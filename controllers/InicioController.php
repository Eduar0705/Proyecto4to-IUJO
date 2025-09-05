<?php
require_once __DIR__ . '/../model/Inicio.php';
class InicioController
{
    public $modelo;
    public function __construct()
    {
        $this->modelo = new Inicio();
    }
    public function home() {
        $title = "Inicio";
        require_once 'views/home/index.php';
    }
}