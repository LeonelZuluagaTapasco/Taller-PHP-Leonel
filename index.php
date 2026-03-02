<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\TallerController;

$controlador = new TallerController();
$controlador->mostrarTodo();