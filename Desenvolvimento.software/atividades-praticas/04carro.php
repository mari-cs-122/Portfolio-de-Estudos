<?php
class carro{
    public $marca ;
    public $modelo;
    public $ano; 
    
    public function __construct ($m, $mo, $a){
        $this-> marca= $m;
        $this-> modelo= $mo;
        $this-> ano=$a;
}
 public function exibir_informacaos(){
    echo "marca: $this->marca| modelo: $this->modelo| ano: $this->ano";
 }
}
$fiat = new carro("Fiat", "uno", "2000");
$fiat->exibir_informacaos();
