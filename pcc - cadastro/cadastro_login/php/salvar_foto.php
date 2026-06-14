<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(0); // Desativa warnings
require_once '../../banco/conexao_banco.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_POST['usuario_id'];
    
    $nome_arquivo = null;

// Caso 1: Usar foto padrão (fotoPadrao.png)
if (isset($_POST['usar_padrao']) && $_POST['usar_padrao'] === 'true') {
    $nome_arquivo = $_POST['nome_foto'];
    
    $sql = "UPDATE usuarios SET foto_perfil = ? WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("si", $nome_arquivo, $usuario_id);
    
    if ($stmt->execute()) {
        echo json_encode(['sucesso' => true]);
    } else {
        echo json_encode(['sucesso' => false, 'erro' => 'Erro no banco']);
    }
    exit;
}


    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === 0){
        $arquivo = $_FILES['foto'];
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        
        $extensoes_validas = ['jpg', 'jpeg', 'png'];
        
        if(!in_array(strtolower($extensao), $extensoes_validas)) {
            echo json_encode(['sucesso' => false, 'erro' => 'Formato inválido']);
            exit();
        }
        
        $nome_arquivo = 'usuario' . $usuario_id . '_' . time() . '.' . $extensao;
        
        // CORREÇÃO: Usar caminho absoluto
        $pasta =  "../../banco/armazem/foto_perfil/";
        
        
        $caminho = $pasta . $nome_arquivo;
        
        if(move_uploaded_file($arquivo['tmp_name'], $caminho)) {
            $sql = "UPDATE usuarios SET foto_perfil = ? WHERE id = ?";
            $stmt = $conexao->prepare($sql);
            $stmt->bind_param("si", $nome_arquivo, $usuario_id);
            
            if($stmt->execute()) {
                echo json_encode(['sucesso' => true]);
            } else {
                echo json_encode(['sucesso' => false, 'erro' => 'Erro no banco']);
            }
        } else {
            echo json_encode(['sucesso' => false, 'erro' => 'Erro ao mover arquivo']);
        }
    } else {
        echo json_encode(['sucesso' => false, 'erro' => 'Nenhum arquivo']);
    }
} else {
    echo json_encode(['sucesso' => false, 'erro' => 'Método inválido']);
}
?>