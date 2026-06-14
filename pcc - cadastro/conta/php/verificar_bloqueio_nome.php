<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$usuario_id = $_GET['usuario_id'] ?? $_SESSION['usuario_id'];

include '../../banco/conexao_banco.php';

$sql = "SELECT ultima_alteracao_nome FROM usuarios WHERE id = ?";
$stmt = $conexao -> prepare($sql);
$stmt -> bind_param("i", $usuario_id);
$stmt -> execute();
$resultado = $stmt -> get_result();
$usuario = $resultado -> fetch_assoc();

$ultimaAlteracao = $usuario['ultima_alteracao_nome'];
$diasPassados = $ultimaAlteracao ? floor((time() - strtotime($ultimaAlteracao)) / 86400) : 31;

if ($ultimaAlteracao && $diasPassados < 30){
    echo json_encode(['bloqueado' => true, 'dias_restantes' => 30 - $diasPassados]);
}
else{
    echo json_encode(['bloqueado' => false]);
}
?>