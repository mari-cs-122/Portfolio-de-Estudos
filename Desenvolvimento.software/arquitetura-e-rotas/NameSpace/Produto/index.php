<?php 

    require 'Estoque/produto.php';
    require 'Loja/produto.php';

    $produto_Loja = new \Loja\Produto();
    echo $produto_Loja->mostrar();
    
    $produto_Estoque = new \Estoque\Produto();
    echo $produto_Estoque->mostrar();



