<?php
// Iniciar sessão para guardar dados do usuário logado
session_start();

include '../../banco/conexao_banco.php';

$email = $_POST['email'];
$senha = $_POST['senha'];
// $redirect = $_POST['redirect']; // Volta para página que estava

$erro = false;
$mensagem_erro = "";

// VERIFICAÇÃO
if (empty($email) || empty($senha)){
$erro = true;
$mensagem_erro = "Preencha todos os campos";
}

//PUXAR NO BANCO DE DADOS
if(!$erro){
    $sql_buscar = "SELECT id, usuario, email, senha FROM usuarios WHERE email = ?";
    $stmt = $conexao->prepare($sql_buscar);
    $stmt -> bind_param("s", $email);
    $stmt -> execute();
    $resultado = $stmt->get_result();

    // Verifica se o email existe
    if($resultado -> num_rows == 0){
        $erro = true;
        $mensagem_erro = "Email não encontrado";
    }
    else{
        $usuario_dados =  $resultado -> fetch_assoc();
        $senha_hash = $usuario_dados['senha'];
        $id_usuario = $usuario_dados['id'];
        $nome_usuario = $usuario_dados['usuario'];
    

        // Verifica se as senha batem
        if (password_verify($senha, $senha_hash)){
            $sql_atualizar = "UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?";
            $stmt_update = $conexao->prepare($sql_atualizar);
            $stmt_update -> bind_param('i', $id_usuario);
            $stmt_update -> execute();
            $stmt_update -> close();

            $_SESSION['usuario_id'] = $id_usuario;
            $_SESSION['usuario_email'] = $email;
            $_SESSION['usuario_nome'] = $nome_usuario;


            // REDIRECIONAR DE VOLTA PARA O VÍDEO
            // if (!empty($redirect)) {

            echo "<script>window.location.href = '../../conta/perfil.php?id=" . $id_usuario . "';</script>";
            // }

            exit();
        }

        else{
            $erro = true;
            $mensagem_erro = "senha incorreta";
        }
    }
}
    // Fecha a conexão
    $conexao->close();

if($erro){
    echo $mensagem_erro;
}




?>