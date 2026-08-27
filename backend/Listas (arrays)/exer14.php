<?php
$vendas=[2200,788,227,2500];
$contador=0;
foreach($vendas as $venda){
    if($venda >= 1000){
    $contador ++;
    }
}
 echo $contador."<br>"; 