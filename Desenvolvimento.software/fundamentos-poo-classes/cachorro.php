<?php 
     
     class cachorro{ 
        public $nome; 
        public $idade;
        public $raça; 
        public $brinquedo_fav;
        public $comida_fav;

        public function latiu (){
            echo "latiu"."<br>";
        }
        public function dormiu (){
            echo "dormiu"."<br>";
        }
     }

    $bela = new cachorro ();
    $bela->nome = "Bela Maria";
    $bela->idade= 13;
    $bela->raça= "Manga chupada";
    $bela->brinquedo_fav= "Bolinha";
    $bela->comida_fav= "ração do gato";
    $bela-> latiu();
    $bela-> dormiu();



     echo $bela->nome."<br>" ;
     echo $bela->idade. "<br>";
     echo $bela->raça ."<br>"; 
     echo $bela->brinquedo_fav."<br>";  
     echo $bela->comida_fav."<br>";
     
     ?> 