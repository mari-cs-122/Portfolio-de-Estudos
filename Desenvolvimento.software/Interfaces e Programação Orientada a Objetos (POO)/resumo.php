<?php

class pessoa {
private $nome;
private $idade;

public function __construct(string $n, int $i){
        $this->nome = $n;
        $this->idade = $i;
    }


    public function getNome():string{
        return $this->nome;
    }
    public function setNome(string $n):void{
        $this->nome = $n;
    }
    public function getIdade():int{
        return $this->idade;
    }
    public function setIdade(int $i):void{
        $this->idade = $i;
    }
}
$obj = new pessoa("Mariana",18);
echo $obj->getNome()."<br>";
echo $obj->getIdade()."<br>";
$obj->setNome("pedro ");
$obj->setIdade(18);
echo $obj->getNome()."<br>";
echo $obj->getIdade(). "<br>";


?>