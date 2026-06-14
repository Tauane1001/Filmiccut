<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

// VERIFICA SE O USUÁRIO ESTÁ LOGADO
if (!isset($_SESSION['usuario_id'])){
    echo json_encode(['sucesso' => false, 'erro' => 'Usuário não logado']);
    exit();
}

$usuario_id = $_POST['usuario_id'];

// VERIFICA SE O ARQUIVO FOI ENVIADO
if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK){
    echo json_encode(['sucesso' => false, 'erro' => 'Nenhuem arquivo enviado']);
    exit();
}

include '../../banco/conexao_banco.php';

$arquivo = $_FILES['foto']; // pega o nome
$extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION)); // pega a extensão
$extensoes_validas = ['jpg', 'jpeg', 'png'];

// CHECA SE É VALIDO A EXTENSÃO
if(!in_array(strtolower($extensao), $extensoes_validas)){
    echo json_encode(['sucesso' => false, 'erro' => 'Formato inválido']);
    exit();
}

// BUSCA A FOTO ATUAL DO USUÁRIO
$sql_buscar = "SELECT foto_perfil FROM usuarios WHERE id = ?";
$stmt = $conexao -> prepare($sql_buscar);
$stmt -> bind_param("i", $usuario_id);
$stmt -> execute();
$resultado = $stmt -> get_result();
$usuario = $resultado -> fetch_assoc(); 
$foto_antiga = $usuario['foto_perfil'];

$pasta_perfil = '../../banco/armazem/foto_perfil/';

// APAGA A FOTO ANTIGA CASO NÃO SEJA A PADRÃO
if (!empty($foto_antiga) && $foto_antiga !== 'fotoPadrao.png'){
    $caminho_antigo = $pasta_perfil . $foto_antiga;
    if (file_exists($caminho_antigo)){
        unlink($caminho_antigo); // Deleta o arquivo antigo
    }
}

// CRIAR NOME NOVO COM A EXTENSÃO CORRETA
$nome_arquivo = 'usuario' . $usuario_id . '_' . time() . '.' . $extensao;
$caminho = $pasta_perfil . $nome_arquivo;

// SALVAR NOVA FOTO
if (move_uploaded_file($arquivo['tmp_name'], $caminho)){
    // ATUALIZAR O BANCO COM O NOVO NOME
    $sql = "UPDATE usuarios SET foto_perfil = ? WHERE id = ?";
    $stmt = $conexao -> prepare($sql);
    $stmt -> bind_param("si", $nome_arquivo, $usuario_id);

    if ($stmt -> execute()){
        echo json_encode(['sucesso' => true]);
    }
    else{
        echo json_encode(['sucesso' => false, 'erro' => 'Erro ao atualizar banco']);
    }
}
else{
    echo json_encode(['sucesso' => false, 'erro' => 'Erro ao salvar arquivo']);
}

?>