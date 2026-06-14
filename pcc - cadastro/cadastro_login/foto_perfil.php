<?php
// Verificar se recebeu o ID do usuário
if(!isset($_GET['id'])) {
    header("Location: php/cadastro.php");
    exit();
}
$usuario_id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Selecionar sua foto</title>
</head>
<body>

    <img id="preview" src="../banco/armazem/foto_perfil/fotoPadrao.png" alt="Prévia" class="preview-img">
    
    <button id="btnEnviar">Enviar foto</button>
    <input type="file" id="inputFoto" accept="image/*" style="display:none">
    
    <button id="btnSalvar">Salvar</button>
    <button id="btnPular">Pular</button>

    <!-- Passar o ID do PHP para o JavaScript via atributo -->
    <input type="hidden" id="usuarioId" value="<?php echo $usuario_id; ?>">

    <!-- Arquivo JS separado -->
    <script src="script/3.js"></script>

</body>
</html>