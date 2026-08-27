<?php
class animal{
        public $nome; 
        public $raca;
        public $cor;

        public function andou(){
            echo "ele andou";
        }
        public function exibirInformações() {
            echo "nome: $this->nome| raca: $this->raca| cor: $this->cor";
        }
        
    }
    $cachorro= new animal();
    $cachorro->nome="frederico";
    $cachorro->raca= "cachorro";
    $cachorro->cor= "branco";
    $cachorro-> andou();
    $cachorro-> exibirInformações();

?>
