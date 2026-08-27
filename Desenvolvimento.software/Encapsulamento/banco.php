<?php

class ContaBancaria{
    private $titular;
    private $saldo;

    public function __construct($t,$s){
        $this->titular = $t;
        $this->saldo = $s;
    }
    public function setTitular($t){
        $this->titular = $t;
    }
    public function getTitular(){
        return $this->titular ."<br>";
    }
    public function getSaldo(){
        return $this->saldo ."<br>";
    }
    public function depositar($valor){
        if ($valor <=0){
            echo "Valor invalido";
        }
        $this->saldo += $valor;
    }
    public function sacar($valor){
        if($this->getSaldo()< $valor || $valor < 0){
            echo "Valor invalido";
        } 
        else {
            $this->saldo -= $valor;
        }
    }
}
$mariana = new ContaBancaria("Mariana",100);
echo $mariana->getTitular();
echo $mariana->getSaldo();