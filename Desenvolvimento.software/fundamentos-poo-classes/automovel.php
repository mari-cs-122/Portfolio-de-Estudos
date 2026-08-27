<?php 
    class automovel {
        public $marca; 
        public $cor ;
        public $modelo ;
        public $ano ;


        public function andar () {
            echo "Andou";
        }
        public function frear (){ 
            echo "Freou"; 
        }
        public function exibirInformações() {
            echo "marca: $this->marca, cor: $this->cor, modelo: $this-> modelo, ano: $this->ano "; 
        }

    }


    $carro= new automovel();
    $carro-> marca = " Fiat";
    $carro-> cor = " verde"; 
    $carro-> modelo = "uno";
    $carro-> ano= 1980;
    $carro-> exibirInformações();
    
    
    echo $carro-> marca. "<br>";
    echo $carro-> cor. "<br>";
    echo $carro-> modelo. "<br>";
    echo $carro-> ano. "<br>";


?>   