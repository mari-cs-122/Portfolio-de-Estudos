<?php
class Aluno {
    private $nome;
    private $nota1;
    private $nota2;
    private $nota3;
    private $nota4;

    public function __construct($n, $n1, $n2, $n3, $n4){
        $this->nome = $n;
        $this->nota1 = $n1;
        $this->nota2 = $n2;
        $this->nota3 = $n3;
        $this->nota4 = $n4;
    }

    public function setNome($n){
        $this->nome = $n;
    } 

    public function setNota1($n1){
        $this->nota1 = $n1;
    }  

    public function setNota2($n2){
        $this->nota2 = $n2;
    }

    public function setNota3($n3){
        $this->nota3 = $n3;
    } 

    public function setNota4($n4){
        $this->nota4 = $n4;
    }        

    public function getMedia(){
        return ($this->nota1 + $this->nota2 + $this->nota3 + $this->nota4) / 4;
    }

    public function getNome(){
        return $this->nome . "<br>";
    }

    public function foiAprovado(){
        return $this->getMedia() >= 15 ? "Aprovado<br>" : "Reprovado<br>";
    }
}

$aluno = new Aluno("Mariana", 23, 21, 18, 20);
echo $aluno->getNome();
echo $aluno->foiAprovado();
?>