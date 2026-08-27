<?php 
    class automovel {
        public $marca; 
        public $cor ;
        public $modelo ;
        public $ano ;

        public function __construct ($m, $c, $mo, $a){
            $this-> marca= $m;
            $this-> cor= $c;
            $this-> modelo=$mo;
            $this-> ano=$a;

        }
// métodos 
        public function getMarca(){
            return $this->marca;
        }

        public function getCor(){ 
            return $this->cor;
        }
        public function getModelo(){ 
            return $this->modelo; 
        }
        public function getAno(){ 
             return $this->ano; 
        }
        public function exibirInformações() {
            echo "marca: $this->marca, cor: $this->cor, modelo: $this-> modelo, ano: $this->ano "; 
        }
        }
//objetos 

    $carro = new automovel("fiat","verde","uno", 1980);
    echo $carro->getMarca();
    echo $carro->getCor();
    echo $carro->getMarca();
    echo $carro->getMarca();
 


    




?>   