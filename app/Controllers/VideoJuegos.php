<?php
namespace App\Controllers;

use App\Models\VideoJuegoModel;

class VideoJuegosController {
    private $model;

    public function __construct() {
        $this->model = new VideoJuegoModel();
    }

    public function index() {
        $juegos = $this->model->obtenerTodos();
        $title = 'Lista de Juegos';
        $css_specific = 'juegos';
        $content = '../app/Views/Juegos/index.php';
        require '../app/Views/layout.php';
    }

}