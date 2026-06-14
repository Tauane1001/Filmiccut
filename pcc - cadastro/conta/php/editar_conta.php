<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$usuario_id = $_POST['usuario_id'];
$nome = $_POST['nome'];
$nomeAlterado = $_POST['nome_alterado'] === 'true';

include '../../banco/conexao_banco.php';

if($nomeAlterado){
    $sql = "UPDATE usuarios SET usuario = ?, ultima_alteracao_nome = NOW() WHERE id = ?";
    $stmt = $conexao -> prepare($sql);
    $stmt -> bind_param("si", $nome, $usuario_id);
}
else {
    $sql = "UPDATE usuarios SET usuario = ? WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("si", $nome, $usuario_id);
}

// Se tiver senha, atualiza também
if (!empty($_POST['senha'])) {
    $senhaCripto = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $sqlSenha = "UPDATE usuarios SET senha = ? WHERE id = ?";
    $stmtSenha = $conexao->prepare($sqlSenha);
    $stmtSenha->bind_param("si", $senhaCripto, $usuario_id);
    $stmtSenha->execute();
}

if ($stmt->execute()) {
    echo json_encode(['sucesso' => true]);
} else {
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao atualizar']);
}

$stmt->close();
$conexao->close();


?>