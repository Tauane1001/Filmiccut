<?php
include '../../banco/conexao_banco.php';

// RECEBER DADOS DOS FORMULÁRIO
$usuario = $_POST['usuario'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$senha_confirmar = $_POST['senha_confirmar'];
$confirmacao_idade = isset($_POST['confirmacao_idade']) ? 1 : 0;
$aceite_termos = isset($_POST['aceite_termos']) ? 1 : 0;
// $redirect = $_POST['redirect']; // voltar para a pasta que estava antes

$erro = false;
$mensagem_erro = "";


// VERIFICAÇÃO
// Vê se todos os campos estão preenchidos
if (empty($usuario) || empty($email) || empty($senha) || empty($senha_confirmar)){
    $erro = true;
    $mensagem_erro = "Preencha todos os campos";
}

// Verifica email
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $erro = true;
    $mensagem_erro = "Email inválido";
}

// Verifica se a senha tem no mínimo 8 caracteres
elseif (strlen($senha) < 8) {
    $erro = true;
    $mensagem_erro = "No minimo 8 caracteres";
}

// Vê se as senha coincidem
elseif($senha !== $senha_confirmar){
    $erro = true;
    $mensagem_erro = "As senha precisam ser iguais";
}

// Vê se os checkBox foram selecionados
elseif (!$confirmacao_idade || !$aceite_termos){
    $erro = true;
    $mensagem_erro = "Você deve aceitar os termos e confirmar que tem idade suficiente.";
}

// CRIPTOGRAFIA
if(!$erro){
    // criptografa a senha caso não tenha dado erro
    $senha_cripto = password_hash($senha, PASSWORD_DEFAULT);
}


// VERIFICA SE O EMAIL OU USUARIO JÁ EXISTE
if(!$erro){
    $sql_verificar = "SELECT id FROM usuarios where usuario = ? or email = ?";
    $stmt = $conexao -> prepare($sql_verificar);
    $stmt -> bind_param("ss", $usuario, $email);
    $stmt -> execute();
    $resultado = $stmt -> get_result();

    if ($resultado -> num_rows > 0){
        $erro = true;
        $mensagem_erro = "Email ou usuário já existentes";
    }

    $stmt -> close();
}

// INSERIR DADOS NO BANCO DE DADOS
if(!$erro){
    $sql_inserir = "INSERT INTO usuarios (usuario, email, senha, confirmacao_idade, aceite_termos, data_aceite_termos) VALUES(?,?,?,?,?,now())";
    $stmt = $conexao -> prepare($sql_inserir);
    $stmt->bind_param("sssii", $usuario, $email, $senha_cripto, $confirmacao_idade, $aceite_termos);

    if($stmt -> execute()){
        $usuario_id = $conexao->insert_id;
    
        // CRIA A SESSÃO PARA O USUÁRIO RECÉM-CADASTRADO
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $_SESSION['usuario_id'] = $usuario_id;
        $_SESSION['usuario_email'] = $email;
        $_SESSION['usuario_nome'] = $usuario;
        echo "<script>window.location.href = '../foto_perfil.php?id=" . $usuario_id . "';</script>";
        exit();
    }
    else{
        echo "Erro ao cadastrar: " . $stmt->error;
    }
}

// MENSAGEM
if ($erro){
    echo "<script>alert('".$mensagem_erro."');</script>";
}

?>