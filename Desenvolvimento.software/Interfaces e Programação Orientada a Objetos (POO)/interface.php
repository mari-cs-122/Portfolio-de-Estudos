<?php

interface Autentcavel {
    public function login(string $usuario,string $senha):bool;
}

class usuarioComum implements Autentcavel {
    public function login(string $usuario, string $senha): bool{
        if($usuario == "user" && $senha == "1234"){
            echo "Usuário logado";
            return true;
        }
        else{
            echo "Dados incorretos";
            return false;
        }

    }
}
$usuario = new usuarioComum();
$usuario -> login("user","1234");
