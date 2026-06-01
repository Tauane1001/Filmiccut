<?php
// player.php
session_start();
require_once '../abrirFilme/paginas/filmes_detalhes.php';

$id = $_GET['id'] ?? '';
$trailer = $_GET['trailer'] ?? '';
$urlVideo = '';
$filme = null;
$isTrailer = false;

// Verifica se é trailer ou filme
if ($trailer && isset($filmesDetalhes[$trailer])) {
    $filme = $filmesDetalhes[$trailer];
    $urlVideo = $filme['urlTrailer'];
    $isTrailer = true;
} else if ($id && isset($filmesDetalhes[$id])) {
    $filme = $filmesDetalhes[$id];
    $urlVideo = $filme['urlFilme'];
    $isTrailer = false;
} else {
    die('<h1>Conteúdo não encontrado</h1><a href="../telaInicial/index.php">Voltar</a>');
}

// Verifica se o vídeo existe
if (empty($urlVideo)) {
    die('<h1>Vídeo indisponível</h1><a href="javascript:history.back()">Voltar</a>');
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($filme['titulo']) ?> - <?= $isTrailer ? 'Trailer' : 'Assistir' ?></title>
    <link rel="stylesheet" href="player.css">
    <script>
        window.filmeAtual = <?= json_encode($filme) ?>;
        window.isTrailer = <?= $isTrailer ? 'true' : 'false' ?>;
    </script>
    <script src="../abrirFilme/js/filmes-data.js"></script>
    <script src="player.js"></script>
</head>
<body>



<div class="player-container">
    <div class="voltar" onclick="window.history.back()">← Voltar</div>
    
    <video id="player" controls autoplay>
        <source src="<?= htmlspecialchars($urlVideo) ?>" type="video/mp4">
        Seu navegador não suporta vídeo.
    </video>
</div>

<!-- MODAL DE AVALIAÇÃO (só aparece para filmes, não para trailers) -->
<div id="modalAvaliacao" class="modal-avaliacao" style="<?= $isTrailer ? 'display: none;' : '' ?>">
    <div class="modal-conteudo">
        <h2>Avalie o Filme</h2>
        <div class="modal-campo">
            <select id="notaFilme">
                <option value="">Selecione uma nota</option>
                <option value="1">1 - Péssimo</option>
                <option value="2">2 - Ruim</option>
                <option value="3">3 - Regular</option>
                <option value="4">4 - Bom</option>
                <option value="5">5 - Muito Bom</option>
                <option value="6">6 - Ótimo</option>
                <option value="7">7 - Excelente</option>
                <option value="8">8 - Fantástico</option>
                <option value="9">9 - Incrível</option>
                <option value="10">10 - Perfeito</option>
            </select>
        </div>
        <div class="modal-botoes">
            <button id="btnEnviarNota" class="btn-primario">Enviar Avaliação</button>
            <button id="btnFecharModal" class="btn-secundario">Fechar</button>
        </div>
    </div>
</div>

<!-- ÁREA DE COMENTÁRIOS -->
<div class="comentarios-player">
    <h3>Comentários</h3>
    <div class="area-comentario">
        <textarea id="inputComentarioPlayer" placeholder="Escreva um comentário..."></textarea>
        <button id="btnEnviarComentarioPlayer" class="btn-primario">Enviar Comentário</button>
    </div>
    <div id="listaComentariosPlayer"></div>
</div>


<?php include '../rodape/rodape.php'; ?>
</body>
</html>