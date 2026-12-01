<?php
namespace Controllers;
use Models\Vehiculo;
use Models\Auto;
use Models\Moto;
use Views\VistaVehiculo;

class vehiculoController
{
    private $vista;
    /**
     * @param VistaVehiculo $vista
     */
    public function __construct(VistaVehiculo $vista)
    {
        $this->vista = $vista;
    }

    public function demostrar()
    {
        $this->vista->mostrarTitulo("Demostracion del ejercicio");
        $vehiculos = array(
            new Vehiculo("Generica", "Disponible", "Vehiculo"),
            new Auto("ford", "nuevo", 2),
            new Auto("chevrolet", "open box", 4),
            new Moto("suzuki", "usada", 1800),
            new Moto("yamaha", "nuevo", 250)
        );

        foreach ($vehiculos as $vehiculo) {
            $this->vista->mostrarVehiculo($vehiculo);
            $this->vista->monstrarSeparador();
        }
    }
}
