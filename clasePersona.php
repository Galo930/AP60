<?php
class Persona{
    private $nombre;
    private $edad;

    public function __construct($nombre, $edad){
        $this->nombre = $nombre;
        $this->edad = $edad;
    }
    public function setNombre($nombre){
        if(empty($nombre)){
            echo "El nombre no puede estar vacio <br>";
            return;
        }
        $this->nombre =$nombre;
    }
    public function setEdad($edad){
        if($edad<0 || $edad > 12){
            echo "Edad no valida <br>";
            return;
        }
        $this->edad = $edad;
    }

     public function getNombre() {
        return $this->nombre;
    }

    public function getEdad() {
        return $this->edad;
    }

}
$persona = new Persona("Aaron", 10);

echo "Nombre: " . $persona->getNombre() . "<br>"; 
echo "Edad: " . $persona->getEdad() . "<br>";    

$persona->setNombre("Aaron");     
$persona->setEdad(10); 