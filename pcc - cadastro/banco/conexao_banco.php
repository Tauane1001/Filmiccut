<?php

$servidor = "localhost";
$usuario_banco = "root";
$senha_banco = "";
$banco_dados = "banco_tcc";

$conexao = new mysqli($servidor, $usuario_banco, $senha_banco, $banco_dados);

if($conexao->connect_error){
    die("Erro na conexão: " . $conexao->connect_error);
}

?>