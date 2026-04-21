<?php
    /*
    ESSE CÓDIGO PHP RECEBE DOIS VALORES E RETORNA TODOS OS NÚMEROS QUE ESTÃO ENTRE ELES
    */

    # Pega os valores
    $pv= $_REQUEST['pv'];
    $sv= $_REQUEST['sv'];

    # Passa por todos os números entre os valores, printando cada um deles
    for ($i = $pv + 1; $i < $sv; $i++){
        echo "$i ";
    }
?>
