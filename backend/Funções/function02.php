<?php

function validarEmail(string $email):bool{
    $validacao = filter_var($email, FILTER_VALIDATE_EMAIL);
    if($validacao){
        return true;
    }
    else{
        return false;
    }
}
echo validarEmail("marianacs122@gmail.com")."<br>";

function gerarSlug(string $titulo):string{
    $slug=strtolower($titulo);
    $slug =preg_replace('/[^a-z0-9\s]/','',$slug);
    $slug =preg_replace('/\s+/','-',$slug);
    return $slug;
}
echo gerarSlug("Olá Mundo!!");