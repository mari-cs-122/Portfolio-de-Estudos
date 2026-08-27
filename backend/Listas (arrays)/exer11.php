<?php 
 
 $notas=[4,8,3,2];
 $soma=0;
 $contador=0;
 foreach($notas as $nota){
   $soma= $soma + $nota;
   $contador++;
 }
 $media=$soma/$contador;
 echo $media;
    