<?php
    /* 
    ESSE CÓDIGO PHP PEGA O VALOR DO HTML E DIZ SE É IGUAL, MAIOR OU MENOR QUE ZERO
    */

    $valor = $_REQUEST['valor']; // Pega o valor

    // Compara com o zero
    if($valor == 0){
        echo "Igual a Zero";
    } elseif ($valor > 0){
        echo "Valor Positivo";
    } else{
        echo "Valor Negativo";
    }
?>