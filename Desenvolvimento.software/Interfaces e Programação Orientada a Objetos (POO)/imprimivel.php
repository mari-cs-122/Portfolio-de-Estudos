<?php

use Dom\Document;

interface Imprimivel{
    public function imprimir():void;

    }
    class documentoPDF implements Imprimivel{
        public function imprimir():void{
            echo "Imprimindo PDF <br>";
        }
    }
    class imagemJPEG implements Imprimivel{
        public function imprimir():void{
            echo "Impimindo imagem JPEG ";
        }
    }
$documento = new documentoPDF();
$documento ->imprimir();

$imagem = new imagemJPEG();
$imagem -> imprimir();  
    
