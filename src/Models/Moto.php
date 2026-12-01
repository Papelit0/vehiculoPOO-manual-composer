<?php

namespace Models;
class Moto extends Vehiculo {
    private $cilindrada;

    public function __construct($marca, $estado, $cilindrada){
        parent::__construct($marca, "Moto", $estado);
        $this -> cilindrada = $cilindrada;
    }
public function getCilindrada(){
    return $this ->cilindrada;
}
public function setCcilindrada($cilindrada){
    $this -> cilindrada = $cilindrada;
}
	public function mostrarInfo(){
        return parent::mostrarInfo() . " | Puertas : {$this ->cilindrada}";
    }
}