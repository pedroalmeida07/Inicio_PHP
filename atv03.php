<?php
    /* 
    ESSE CÓDIGO RECEBE DOIS VALORES E RETORNA ELES EM ORDEM CRESCENTE
    */

    $lista = [$_REQUEST['A'], $_REQUEST['B']]; # Coloca os valores em uma lista
    sort($lista); # Ordena os valores
    echo "$lista[0] $lista[1]";
?>