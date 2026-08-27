<?php
class contaBancaria{
    public $titular;
    public $saldo;

    public function __construct ($t,$s){
        $this-> titular= $t;
        $this-> saldo= $s;
    }
    public function exibir_saldo(){
        echo "titular: $this->titular| saldo: $this->saldo";
     }
     public function depositar($valor){
        $this->saldo=$this->saldo + $valor;
     }
     public function sacar($valor){
       if( $this->sacar=$this->sacar < $valor){
        echo "saldo indisponivel";
       }
       else{
        $this->sacar=$this->sacar - $valor;
       }
    }
} 
$conta = new contaBancaria("Mariana",  2.50);
$conta->depositar(200);
$conta->exibir_saldo();
$conta->sacar(300);
?> 