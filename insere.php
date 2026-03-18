	<?php

		include 'conexaoBanco.php';

		$nome=$_POST["txtNome"];
		$cpf=$_POST["txtCpf"];
		$email=$_POST["txtEmail"];
		$cidade=$_POST["txtCidade"];
		$estado=$_POST["txtEstado"];
		$comentario=$_POST["txtComentario"];

		$sql = "INSERT INTO cadastro VALUES";
		$sql .= "('$nome','$email','$cidade','$estado','$comentario','$cpf')";

		if ($conexao->query($sql) === true)
		{
			echo "Usuário Incluído!<br><br>";
		}
		else
		{
			echo "ERRO: " . $sql . "<br>" . $conexao->error;
		}

	?>