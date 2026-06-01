<?php
session_start();

$usuariosFile = __DIR__ . '/usuarios.json';
if (file_exists($usuariosFile)) {
    $usuarios = json_decode(file_get_contents($usuariosFile), true);
} else {
    $usuarios = [];
}

$modo = $_GET['modo'] ?? 'cadastro';

// Processa registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'registrar') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    
    if (empty($nome) || empty($email) || empty($senha)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos!']);
        exit;
    } elseif (strlen($nome) < 3) {
        echo json_encode(['success' => false, 'message' => 'Nome deve ter pelo menos 3 caracteres!']);
        exit;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Digite um e-mail válido!']);
        exit;
    } elseif ($senha !== $confirmar_senha) {
        echo json_encode(['success' => false, 'message' => 'As senhas não coincidem!']);
        exit;
    } elseif (strlen($senha) < 6) {
        echo json_encode(['success' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres!']);
        exit;
    } elseif (isset($usuarios[$email])) {
        echo json_encode(['success' => false, 'message' => 'Este e-mail já está cadastrado!']);
        exit;
    } else {
        $usuarios[$email] = [
            'nome' => $nome,
            'senha' => password_hash($senha, PASSWORD_DEFAULT),

            // FOTO FAKE PADRÃO
    'foto' => 'teste.jpg'
        ];
        file_put_contents($usuariosFile, json_encode($usuarios, JSON_PRETTY_PRINT));
        
        // ===== FAZ LOGIN AUTOMÁTICO APÓS CADASTRO =====
        $_SESSION['usuario_id'] = $email;
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_foto'] = 'teste.jpg';
        
        echo json_encode(['success' => true, 'message' => 'Cadastro realizado com sucesso!']);
        exit;
    }
    
    echo json_encode(['success' => false, 'message' => $erro ?? 'Erro desconhecido']);
    exit;
}

// Processa login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'login') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    
    if (empty($email) || empty($senha)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos!']);
        exit;
    } elseif (isset($usuarios[$email]) && password_verify($senha, $usuarios[$email]['senha'])) {
        $_SESSION['usuario_id'] = $email;
        $_SESSION['usuario_nome'] = $usuarios[$email]['nome'];
        $_SESSION['usuario_foto'] = $usuarios[$email]['foto']; 
        echo json_encode(['success' => true, 'message' => 'Login efetuado com sucesso!']);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'E-mail ou senha incorretos!']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $modo === 'login' ? 'Login' : 'Cadastro' ?> - Ai Calica</title>
    <link rel="stylesheet" href="css/cadastro.css">
</head>
<body>



<div class="cadastro-container">
    <div class="cadastro-card">
        
        <?php if ($modo === 'login'): ?>
            
            <div id="mensagemLogin" class="mensagem" style="display: none;"></div>

            <form id="formLogin" class="cadastro-form" novalidate>
                <input type="hidden" name="acao" value="login">
                
                <div class="input-group">
                    <label>E-MAIL</label>
                    <input name="email" type="email" required placeholder="seu@email.com">
                </div>
                
                <div class="input-group">
                    <label>SENHA</label>
                    <input name="senha" type="password" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-primario">Entrar</button>
            </form>
            
            <a href="?modo=cadastro" class="link-auxiliar">Criar uma conta</a>

        <?php else: ?>
            
            <div id="mensagemCadastro" class="mensagem" style="display: none;"></div>

            <form id="formCadastro" class="cadastro-form" novalidate>
                <input type="hidden" name="acao" value="registrar">
                
                <div class="input-group">
                    <label>NOME COMPLETO</label>
                    <input name="nome" type="text" required placeholder="Seu nome">
                </div>
                
                <div class="input-group">
                    <label>E-MAIL</label>
                    <input name="email" type="email" required placeholder="seu@email.com">
                </div>
                
                <div class="input-group">
                    <label>SENHA</label>
                    <input name="senha" type="password" required placeholder="mínimo 6 caracteres">
                </div>
                
                <div class="input-group">
                    <label>CONFIRMAR SENHA</label>
                    <input name="confirmar_senha" type="password" required placeholder="digite novamente">
                </div>
                
                <button type="submit" class="btn-primario">Cadastrar</button>
            </form>
            
            <a href="?modo=login" class="link-auxiliar">Já tenho uma conta</a>
            
        <?php endif; ?>
        
    </div>
</div>

<script src="cadastra.js"></script>
</body>
</html>