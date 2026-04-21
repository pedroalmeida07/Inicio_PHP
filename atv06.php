<?php
    /*
    O CÓDIGO PHP RECEBE DOIS VALORES, PERCORRE OS NÚMEROS ENTRE ELES E RETORNA DUAS LISTAS: UMA COM OS VALORES PARES E OUTRA COM OS ÍMPARES
    */

    # Pega os dois valores do html
    $pv= $_REQUEST['pv'];
    $sv= $_REQUEST['sv'];

    # Cria as duas listas
    $pares = [];
    $impares = [];

    # Percorre entre os dois valores
    for ($i = $pv; $i <= $sv; $i++){
        
        if($i % 2 == 0){
            $pares[] = $i; # Se for par, adiciona à lista de pares
        } else{
            $impares[] = $i; # Se for ímpar, adiciona à lista de ímpares
        }
    }
    echo "Impar: ". implode(", ", $impares) ."<br>";
    echo "Par: ". implode(", ", $pares) ."<br>";   
?>