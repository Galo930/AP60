<?php
class Coche{
    private $marca;
    private $modelo;
    /**function mostrarInfo(){
        echo "Coche: $marca $modelo";
    }**/
    public function getMarca(){
        return $this->marca;
    }
    public function setMarca($marca){
        $this->marca = $marca;
    }
    public function getModelo(){
        return $this->modelo;
    }
    public function setModelo($modelo){
        $this->modelo = $modelo;
    }
}
$coche1 = new Coche();
$coche1->setMarca("Toyota");
$coche1->setModelo("Corolla");

echo "Coche " . $coche1->getMarca() . " " . $coche1->getModelo();