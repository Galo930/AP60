<?php
class CuentaBancaria{
    private $titular;
    private $saldo;
    public function __construct($titular, $saldoInicial){
        $this->titular= $titular;
        $this->saldo = $saldoInicial;
    }
    public function Depositar($cantidad){
        $this->saldo += $cantidad;
    }
    public function Retirar($cantidad){
        if($cantidad <= $this->saldo){
            $this->saldo -= $cantidad;
        }else{
            echo "No hay saldo suficiente";
        }
    }
    public function getSaldo(){
        return $this->saldo;
    }
}
$cuenta = new CuentaBancaria("Aaron", 300);

$cuenta->depositar(50);   // saldo = 150
$cuenta->retirar(30);     // saldo = 120


echo "<br>" . "Saldo actual: " . $cuenta->getSaldo();