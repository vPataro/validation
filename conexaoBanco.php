<?php
$nomeServidor = "localhost";
$nomeUsuario = "root";
$senha = "";
$nomeBanco = "bd_exemplo";
$conexao = mysqli_connect($nomeServidor, $nomeUsuario, $senha, $nomeBanco);

if(mysqli_connect_error())
{
	die('Erro ao processar'.mysqli_error($conexao));
}
else
{
	echo "Conexão estabelecida com sucesso!";
}
?>