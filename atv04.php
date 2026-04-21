<?php
    /*
    ESSE CÓDIGO RECEBE O VALOR DE UM SALÁRIO E RETORNA ELE COM REAJUSTE, DEPENDENDO DO SALÁRIO BASE.
    */

    $salario = $_REQUEST['salario']; #Pega o salário do html

    # Retorna o salário + reajuste, com base no salário inicial
    if($salario < 300){
        $salario = $salario * 1.5;
    } else{
        $salario = $salario * 1.3;
    }
    echo "O salário com reajuste é de R$ $salario";
?>