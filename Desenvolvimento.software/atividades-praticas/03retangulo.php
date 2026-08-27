<?php

class retangulo{
    public $altura ;
    public $largura  ;

    public function calcular_area(){
        return $this->largura*$this->altura;
    }
}
$r= new retangulo(); 
$r->largura= 10;
$r-> altura = 5;
    echo $r-> calcular_area();
    

