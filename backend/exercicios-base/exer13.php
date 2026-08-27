<?php
 $usuario = "admin";
 $senha = 1234;

 $usuarioLogin = "admin";
 $senhaLogin = 1234;

 if ( $usuario== $usuarioLogin && $senha == $senhaLogin){
    echo "Login bem sucedido ";
 }
 else { 
    echo " Senha ou login incorretos ";
 }
