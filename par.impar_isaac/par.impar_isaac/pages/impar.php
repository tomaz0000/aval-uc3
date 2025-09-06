<?php

$n1 = filter_input(INPUT_GET,"n1", FILTER_VALIDATE_FLOAT);
$n2 = filter_input(INPUT_GET,"n2", FILTER_VALIDATE_FLOAT);
$n3 = filter_input(INPUT_GET,"n3", FILTER_VALIDATE_FLOAT);



//$mensagem ="Números pares e impares : $par $impar  <br>";


$par =0;
$impar =0;

//validacao pra ver se é ou nao par e se for vai contar como "1 par" ou "1 impar"//


if ( $n1 % 2 ==0)
    
    {$par =$par + 1;} 

    else 
        {$impar =$impar +1;

}
if ($n2 % 2 ==0 )
    
    {$par =$par + 1;} 

    else  {    
        $impar =$impar +1;

}

if ($n3 % 2 ==0 )
    
    {$par =$par + 1;} 

    else   
        {$impar =$impar +1 ;

}


// Exibir resultados

echo "numeros pares $par <br>" ."numeros impares $impar" ;


 

?>