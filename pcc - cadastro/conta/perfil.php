<?php
session_start();

// Verificar se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../cadastro_login/login_cadastro.html");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];

// Buscar foto do banco de dados
include '../banco/conexao_banco.php';

$sql = "SELECT foto_perfil, usuario, email FROM usuarios WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

$foto_perfil = $usuario['foto_perfil'];
$nome_usuario = $usuario['usuario'] ?? $usuario_nome;
$email_usuario = $usuario['email'] ?? '';
$senha_usuario = "*******";
?>



<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sua conta</title>
    <link rel="stylesheet" href="css/estilo_perfil.css">
</head>
<body>

<div class="info-usuario" data-usuario-id="<?php echo $usuario_id; ?>">
    <div class="perfil-header">
        <img src="../banco/armazem/foto_perfil/<?php echo $foto_perfil; ?>" alt="foto perfil" class="foto-perfil" id="fotoPerfil">
        <div class="card_editar">                
            <button class="btn-editar" onclick="toggleEditar(this, event)">🖌️</button>
            <div class="botoes-editar">
                <button class="config-editar editar_foto">FOTO</button>
                <button class="config-editar editar_conta">CONTA</button>
            </div>
        </div>
    </div>
    <h2><?php echo htmlspecialchars($nome_usuario); ?></h2>
</div>



<div class="filtros">
    <button class="filtro-btn ativo" data-filtro="historico">Histórico</button>
    <button class="filtro-btn" data-filtro="minha_lista">Minha Lista</button>
    <button class="filtro-btn" data-filtro="meus_videos">Meus Vídeos</button>
</div>


<!-- Campo hidden com o ID do usuário -->
<input type="hidden" id="usuarioId" value="<?php echo $usuario_id; ?>">


<div id="overlay" class="overlay" style="display: none;"></div>

<!--MODAL EDITAR FOTO-->
<div id="modalEditarFoto" class="modal" style="display:none;">
    <div class="modal-conteudo">
        <div class="modal-foto-info">
            <h4>Editar Foto</h4>
            <input type="file" id="inputFotoModal" style="display: none;">
            <img src="../banco/armazem/foto_perfil/<?php echo $foto_perfil; ?>" alt="foto perfil" class="foto-perfil-modal" id="previewFotoModal">
        </div>
        <div class="modal-botoes">
            <button class="modal-btn cancelar_edicao" data-modal="modalEditarFoto">CANCELAR</button>
            <button class="modal-btn salvar_edicao" data-modal="modalEditarFoto">SALVAR</button>
        </div>
    </div>
</div>

<!-- MODAL EDITAR CONTA-->
<div id="modalEditarConta" class="modal" style="display:none;">
    <div class="modal-conteudo">
        <h4>Editar Conta</h4>
        <div class = "campo-nome">
            <label>Nome do Usuário</label>
            <input type="text" id="editarNome" name="nome" value="<?php echo htmlspecialchars($nome_usuario); ?>">
        </div>
        <div class = "campo-email">
            <label>Email</label>
            <input type="email" id="editarEmail" name="email" value="<?php echo htmlspecialchars($email_usuario); ?>" readonly disabled>
        </div>
        <div class = "campo-senha">
            <label>Senha</label>
            <input type="password" id="editarSenha" name="senha" value="<?php echo htmlspecialchars($senha_usuario); ?>" disabled><!--puxar do banco de dados-->
            <button type="button" id="btnAlterarSenha" class="alterarSenha">alterar senha</button>
        </div>
        <div id="confirmarSenhaDiv" style="display:none;">
            <div class="campo-confirmar-senha">
                <label>Confirmar senha</label>
                <input type="password" id="editarConfirmarSenha" name="confirmar_senha" placeholder="Confirme a nova senha">
            </div>
        </div>
        <div class="modal-botoes">
            <button class="modal-btn cancelar_edicao" data-modal="modalEditarConta">CANCELAR</button>
            <button class="modal-btn salvar_edicao" data-modal="modalEditarConta">SALVAR</button>
        </div>
    </div>
</div>

<!--MODAL CONFIRMAÇÃO-->
<div id="modalConfirmacaoNome" class="modal aviso" style="display:none;">
    <div class="modal-conteudo">
        <div class="aviso-alteracao">
            ⚠️ Deseja alterar o nome do usuário? Só poderá ser modificado novamente daqui 30 dias.
        </div>
        <div class="modal-botoes-aviso">
            <button type="button" id="confirmarAlteracaoNome" class="modal-btn">SIM</button>
            <button type="button" id="cancelarAlteracaoNome" class="modal-btn cancelar">NÃO</button>
        </div>
    </div>
</div>

<script src="script/conta.js"></script>

</body>
</html>