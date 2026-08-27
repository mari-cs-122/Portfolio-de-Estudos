<?php
class pessoa{
        public $nome; 
        public $idade;
        public $DataDeNascimento;

        public function falou(){
            echo "falou"."<br>";
        }
        public function exibirInformações() {
            echo "nome: $this->nome| idade: $this->idade| DataDeNascimento: $this->DataDeNascimento";
        }
        
    }
    $mariana= new pessoa();
    $mariana->nome = "Mariana" ;
    $mariana->idade = 17; 
    $mariana->DataDeNascimento ="26/09/2007" ;
    $mariana->falou();
    $mariana-> exibirInformações(); 


   
    ?> 