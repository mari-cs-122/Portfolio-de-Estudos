<?php 
$temperatura= 10;

if($temperatura < 10){
    echo "Muito frio";
}
elseif( $temperatura >=10 && $temperatura <=20){
    echo "frio";
}
elseif( $temperatura >= 21 && $temperatura <= 30){
    echo "Esta agradável";
}
elseif( $temperatura > 30){
    echo "Quente"; 
}
else{
    echo "Temperatura invalida";
}
?>
