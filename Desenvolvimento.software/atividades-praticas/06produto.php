<?php

class produto{
    public $nome; 
    public $preco; 

    public function __construct ($n,$p){
        $this-> nome= $n;
        $this-> preco= $p;
    }
    public function aplicarDesconto($percentual){
        $desconto = ($this->preco*$percentual)/100;
        $this->preco = $this->preco-$desconto;

    }
    public function exibir_informacoes(){
        echo "Produto: $this->nome Preço: $this->preco";
    }
    
}
$produto = new produto("refrigerante",  2.50);
$produto-> aplicarDesconto(10);
$produto -> exibir_informacoes();
