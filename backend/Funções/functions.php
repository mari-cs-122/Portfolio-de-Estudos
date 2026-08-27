<?php 

function mostrarBoasVindas():void{
    echo "Boas Vindas "."<br>";
}

function obterDataAtual():string{
    return date("d/m/y");
}

function soma(int $a, int $b):int{
    return $a+$b; 
}

function estaAtivo(int $valor):bool{
    if( $valor < 100){
        return true ;
    }
    else{
        return false ;
    }
}
 
function apresentacao(string $nome):string{
    return "Olá mundo me chamo $nome";
}

function ehPar(int $numero):bool{
    if($numero % 2==0){
        return true;
    }
    else{ 
        return false;
    }
}



mostrarBoasVindas();
echo obterDataAtual();
echo soma(5,5)."<br>";
echo estaAtivo(11)."<br>";
echo apresentacao("Mariana")."<br>";
echo ehPar(10);