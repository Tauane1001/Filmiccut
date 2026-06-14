<?php
$etapa = '1';
if (isset($_GET['etapa']) && $_GET['etapa'] == '2') {
    $etapa = '2';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $etapa == '1' ? 'Login' : 'Cadastro'; ?></title>
    <link rel="stylesheet" href="css/estilo_cadastro_login.css">
</head>
<body>

<!-- FORMULÁRIO DE LOGIN -->
<div class="form-container <?php echo $etapa == '1' ? 'ativo' : ''; ?>">
    <form method="POST" action="php/login.php">
        
        <div class="campo-login">
            <label>Digite seu email</label>
            <input type="email" name="email" placeholder="Digite seu email">
        </div>
        
        <div class="campo-login">
            <label>Digite sua senha</label>
            <input type="password" name="senha" placeholder="Digite sua senha">
        </div>
        
        <div class="botao-login">
            <button type="submit" class="btn-submit">CONFIRMAR</button>
        </div>

        <div class="link-auxiliar-container">
            <a href="?etapa=2" class="link">Não possuo uma conta</a>
        </div>
    </form>
</div>

<!-- FORMULÁRIO DE CADASTRO -->
<div class="form-container <?php echo $etapa == '2' ? 'ativo' : ''; ?>">
    <form method="POST" action="php/cadastro.php">
        
        <div class="campo-cadastro">
            <label>Digite o nome do seu usuário</label>
            <input type="text" name="usuario" placeholder="digite o nome do seu usuário">
        </div>
        
        <div class="campo-cadastro">
            <label>Digite seu email</label>
            <input type="email" name="email" placeholder="digite seu email">
        </div>
        
        <div class="campo-cadastro">
            <label>Digite sua senha</label>
            <input type="password" name="senha" placeholder="digite sua senha">
        </div>
        
        <div class="campo-cadastro">
            <label>Confirmar senha</label>
            <input type="password" name="senha_confirmar">
        </div>
        
        <div class="checkbox-cadastro">
            <input type="checkbox" name="confirmacao_idade" value="1" required>
            <label>Tenho mais de 16 anos</label>
        </div>
        
        <div class="checkbox-cadastro">
            <input type="checkbox" name="aceite_termos" value="1" required>
            <label>Li e estou de acordo com o <a href="#">Termo de Uso e Política de Privacidade</a></label>
        </div>
        
        <div class="botao-cadastro">
            <button type="submit" class="btn-submit">CADASTRAR</button>
        </div>

        <div class="link-auxiliar-container">
            <a href="?etapa=1" class="link">Já possuo uma conta</a>
        </a>
        </div>
    </form>
</div>
<script src="script/script.js"></script>
</body>
</html>