<?php
    class Produto{

    private $nome;
    private $preco;
    
    public function __construct($n, $p){
        $this->nome = $n;
        $this->preco= $p;
    }
    public function setNome($n){
        $this->nome = $n;
    }
    public function getNome(){
        return $this->nome ."<br>";
    }
    public function setPreco($p){
        if($p <= 0){
            echo "Valor Invalido";
        }
        else {
            $this->preco = $p;
        }
    }
    public function getPreco(){
        return $this->preco ."<br>";
    }
}

$produto = new Produto ("Refrigerante", 17);
echo $produto->getNome();
echo $produto->getPreco();
$produto->setNome("Coca-Cola");
echo $produto->getNome();
$produto->setPreco(17);
echo $produto->getPreco();

    
?>