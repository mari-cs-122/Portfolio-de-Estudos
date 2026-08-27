<?php
 $senha= "123";

 $cost =['cost'=>12];
 $hash= password_hash($senha, PASSWORD_BCRYPT,$cost); 
echo $hash ."<br>";

$senha_digitada= "123";

if (password_verify($senha_digitada,$hash)){
    echo "senha correta";
}
else{
    echo "senha incorreta";
}