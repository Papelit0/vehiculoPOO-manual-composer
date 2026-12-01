<?php
use Controllers\vehiculoController;
use Views\VistaVehiculo;

spl_autoload_register(function(string $class){
    $path = str_replace("\\" , "/" , $class) . ".php";
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaVehiculo;
$controlador = new vehiculoController($vista);
$controlador->demostrar();