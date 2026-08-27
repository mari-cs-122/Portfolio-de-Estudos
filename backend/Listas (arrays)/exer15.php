 <?php
 $produtos =[
    "camiseta"=> 88,
    "calça"=> 108,
    "boné"=>45,
 ];
 echo "<ul>";
 foreach ($produtos as $produto=>$preco){
    echo "<li>", $produto,":",$preco,"</li>";
 }
 "</ul>";