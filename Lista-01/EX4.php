<?php
	$peso = readline("Digite um valor em Kilo Gramas: ");
	$altura = readline("Digite um valor em Metros: ");
	$multi = $altura*$altura;
	$calculo = $multi/$peso;
	echo ("O valor é: ".$calculo);
?>
