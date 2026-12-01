<?php
namespace Models;
class Auto extends Vehiculo {
    private $numeroPuertas;

    public function __construct(string $marca,string $estado,int $numeroPuertas){
        parent::__construct($marca, "Auto", $estado);
        $this -> numeroPuertas = $numeroPuertas;
    }
public function getNumeroPuertas(){
    return $this ->numeroPuertas;
}
public function setNumeroPuertas(int $numeroPuertas){
    $this -> numeroPuertas = $numeroPuertas;
}
	public function mostrarInfo(){
        return parent::mostrarInfo() . " | Puertas : {$this ->numeroPuertas}";
    }
}