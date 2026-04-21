<?php
    /* 
    ESSE CÓDIGO PHP RECEBE 4 VALORES E COMPARA A SOMA DE A E C COM A MULTIPLICAÇÃO DE B E D, DIZENDO SE É MAIOR, MENOR OU IGUAL.
    */

    # Pega os valores colocados nos campos do html
    $A = $_REQUEST['A'];
    $B = $_REQUEST['B'];
    $C = $_REQUEST['C'];
    $D = $_REQUEST['D'];

    # Compara as operações feitas com os valores
    if($A+$C == $B*$D)
    {echo "A+C é igual a B*D";}
    elseif($A+$C > $B+$D)
    {echo "A+C é maior que B*D";}
    elseif($A+$C < $B+$D)
    {echo "A+C é menor que B*D";}
?>


