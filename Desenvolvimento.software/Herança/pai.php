<?php

 class pai{
    public $nome;

    public function apresentar():void{
        echo " Ola, meu nome é $this->nome";
    }
    }
  class estudante extends pai{
    public $escola ;
  }
  $estudante = new estudante ();
  $estudante->nome= "Mariana";
  $estudante->escola= "João Lopes";
  $estudante->apresentar();                     


  class pessoa{
    public $idade;
    public $email;

    public $nome;

    public $altura;
  }
  class pessoaFisica extends pessoa{
    public $cpf;
  }
  class pessoaJuridica extends pessoa{
    public $cnpj;
  }

  $empresa1 = new pessoaJuridica();
  $empresa1->nome = "Mariana"."<br>";
  $empresa1->email = "marianacs122@gmail.com"."<br>";
  $empresa1->cnpj= "marianacs122@gmail.com"."<br>";
  