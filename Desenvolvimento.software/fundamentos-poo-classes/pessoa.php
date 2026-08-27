<?php
    class pessoa{
        public $nome; 
        public $idade;
        public $altura;
        public $sexo;
        public $cpf;
        public $endereco;

        public function falou(){
            echo "falou"."<br>";
        }
        public function andou(){
            echo "andou"."<br>";
        }
        
    }
    $mariana= new pessoa();
    $mariana->nome = "Mariana" ;
    $mariana->idade = 17; 
    $mariana->altura = 1.72;
    $mariana->sexo = "feminino";
    $mariana->cpf = "xxxxxxxxx-xx";
    $mariana->endereco = "cambui";
    $mariana->andou();
    $mariana->falou();

    echo $mariana->nome ."<br>" ;
    echo $mariana->idade. "<br>";
    echo $mariana->altura. "<br>";
    echo $mariana->sexo . "<br>";
    echo $mariana->cpf . "<br>";
    echo $mariana->endereco . "<br>";
    ?> 