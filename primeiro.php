<<?php 
	echo("<div style='text-align: center;'>==========================CÁLCULO DE SALÁRIO==========================><br>");
	
	function descINSS($salario){
		if($salario > 0 && $salario <= 1518 ){
			return  $salario * (7.5/100);
			
		}else if($salario <= 2.793){
			return $salario * (9/100);
			
		}else if($salario <= 4.190){
			return $salario * (12/100);
			
		}else if($salario >= 6000){
			return $salario * (14/100);
			
		}else{
			echo"inválido ....";
		}
	}

	function descIR($salario){
		if($salario > 0 && $salario <= 3.307 ){
			return $salario * (7.5/100);
			
		}else if($salario <= 4.688){
			return $salario * (15/100);
			
		}else if($salario <= 5.830){
			return $salario * (22.5/100);
			
		}else if($salario >= 5.830){
			return $salario * (27.5/100);
			
		}else{
			echo"inválido ....";
		}
	}
     


	$salario = 10000;
    $salariof = $salario;
    $op = "B";

    function clube($opcao){
    	
    	switch ($opcao) {
    		case "A":
    			return 50;
    			break;
    		case "B":
    			return 30;
    			break;
    		case "C":
    			return 20;
    			break;
    		
    		default:
    			return 0;
    			break;
    	}

    }
	

	$resp = clube($op);
    

	echo"<h1 style='text-align: center'>Clube usuário é ".$op;

	$desc1 = descIR($salario);
    $desc2 = descINSS($salario);
    $salariof = $salariof - ($desc1 + $desc2 + $resp );
    
	echo "<h1 style='text-align: center'>Salário em folha = R$" .$salario. "<br>";
	echo "<h2 style='text-align: center;'>Desconto INSS = R$" .$desc2. "<br>";
	echo "<h3 style='text-align: center;'>Desconto IR = R$" .$desc1. "<br>";
	echo "<h3 style='text-align: center;'>Desconto clube = R$" .$resp. "<br>";
	echo "<h4 style='text-align: center;'>Salário Líquido = R$" .$salariof."<br>";

	

	
	


 ?>
