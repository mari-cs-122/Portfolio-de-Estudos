<?php
 $n1=20;
 $n2=0 ;
 $operacao = "/";

 if ($operacao == "+"){
    echo $n1+$n2; 
 }
 elseif ($operacao == "-"){
    echo $n1-$n2;
 }
 elseif ($operacao == "*"){
    echo $n1*$n2;
 }
 elseif ($operacao == "/"){
    if( $n2==0){
     echo "Impossível dividir um número 0";
    }
    else{
        echo $n1/$n2; 
    }
 }
 