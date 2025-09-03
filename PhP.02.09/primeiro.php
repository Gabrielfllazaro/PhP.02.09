<<?php 
	echo("<div style='text-align: center;'>==========================CÁLCULO DE SALÁRIO==========================><br>");
	
	function descINSS($salario){
		if($salario > 0 && $salario <= 1518 ){
			return  $salario * 0.075;
			
		}else if($salario <= 2.793){
			return $salario * 0.09;
			
		}else if($salario <= 4.190){
			return $salario * 0.12;
			
		}else if($salario >= 6000){
			return $salario * 0.14;
			
		}else{
			echo"inválido ....";
		}
	}

	function descIR($salario){
		if($salario > 0 && $salario <= 3.307 ){
			return $salario * 0.075;
			
		}else if($salario <= 4.688){
			return $salario * 0.15;
			
		}else if($salario <= 5.830){
			return $salario * 0.225;
			
		}else if($salario >= 5.830){
			return $salario * 0.275;
			
		}else{
			echo"inválido ....";
		}
	}
     


	$salario = 10000;
    $salariof = $salario;


	
    $desc1 = descIR($salario);
    $desc2 = descINSS($salario);
    $salariof = $salariof - ($desc1 + $desc2);
    
	echo "<h1 style='text-align: center,margin-top: 20px;'>Salário em folha = R$" .$salario. "<br>";
	echo "<h2 style='text-align: center;'>Desconto INSS = R$" .$desc1. "<br>";
	echo "<h3 style='text-align: center;'>Desconto IR = R$" .$desc2. "<br>";
	echo "<h4 style='text-align: center;'>Salário Líquido = R$" .$salariof."<br>";
	
	


 ?>
