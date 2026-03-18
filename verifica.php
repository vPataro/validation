<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<body>
	<?php

		function validaCPF($cpf) 
		{
	
		$cpf = preg_replace( '/[^0-9]/is', '', $cpf );
		
		if (strlen($cpf) != 11) {
			return false;
		}

		if (preg_match('/(\d)\1{10}/', $cpf)) {
			return false;
		}

		for ($t = 9; $t < 11; $t++) {
			for ($d = 0, $c = 0; $c < $t; $c++) {
				$d += $cpf[$c] * (($t + 1) - $c);
			}
			$d = ((10 * $d) % 11) % 10;
			if ($cpf[$c] != $d) {
				return false;
			}
		}
		return true;
		}

		$nome=$_POST["txtNome"];
		$cpf=$_POST["txtCpf"];
		$email=$_POST["txtEmail"];
		$cidade=$_POST["txtCidade"];
		$estado=$_POST["txtEstado"];
		$comentario=$_POST["txtComentario"];
		$erro = 0;

		if (empty($nome) || strstr($nome, ' ')==false)
		{
			echo "Favor digitar o nome corretamente.<br>";
			$erro = 1;
		}

		if (validaCPF($cpf)==false)
		{
			echo "Favor digitar o CPF corretamente.<br>";
			$erro = 1;
		}

		if (empty($email) || strlen($email) < 8 || strstr($email, '@')==false)
		{
			echo "Favor digitar o email corretamente.<br>";
			$erro = 1;
		}

		if (empty($cidade))
		{
			echo "Favor digitar a cidade<br>";
			$erro = 1;
		}

		if (strlen($estado) != 2)
		{
			echo "Favor digitar o estado corretamente[<br>";
			$erro = 1;
		}

		if ($erro == 0)
		{
			echo "Dados corretos!<br><br>";
			include "insere.php";
		}

	?>
</body>
</html>