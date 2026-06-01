<?php
session_start();
require_once 'filmes_detalhes.php';

$id = $_GET['id'] ?? '';
if (!isset($filmesDetalhes[$id])) {
    die('<h1>Filme não encontrado</h1><a href="../../telaInicial/index.php">Voltar</a>');
}
$filme = $filmesDetalhes[$id];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($filme['titulo']) ?> - Ai Calica</title>
    <link rel="stylesheet" href="../css/estilo.css">
    <script>window.filmeAtual = <?= json_encode($filme) ?>;</script>
    <script src="../js/filmes-data.js"></script>
    <script src="detalhe-filme.js"></script>
</head>
<body>


<div id="ConteudoCima">
    <div id="imagemFundo" style="background-image: url('<?= $filme['imagemFundo'] ?>'); background-size: cover; background-position: center top;"></div>
    <div id="tituloFilme"><?= htmlspecialchars($filme['titulo']) ?></div>
    <button id="botaoFilme">ASSISTIR</button>
</div>

<div id="selecao">
    <div class="itensSelecao ativo" data-aba="descricao">Descrição</div>
    <div class="itensSelecao" data-aba="comentarios">Comentários</div>
    <div class="itensSelecao" data-aba="trailer">Trailer</div>
</div>

<div id="conteudoBaixo">
    <div id="descricaoBox" class="conteudoAtivo">
        <div class="enbaixo"><?= nl2br(htmlspecialchars($filme['descricao'])) ?></div>
        <div class="enbaixo">
            <div class="infoLinha"><span class="tituloInfo">Direção</span><span class="valorInfo"><?= htmlspecialchars($filme['direcao']) ?></span></div>
            <div class="infoLinha"><span class="tituloInfo">Roteirista</span><span class="valorInfo"><?= htmlspecialchars($filme['roteirista']) ?></span></div>
            <div class="infoLinha"><span class="tituloInfo">Estrelas</span><span class="valorInfo"><?= htmlspecialchars($filme['estrelas']) ?></span></div>
            <div class="infoLinha"><span class="tituloInfo">Ano</span><span class="valorInfo"><?= $filme['ano'] ?></span></div>
            <div class="infoLinha"><span class="tituloInfo">Duração</span><span class="valorInfo"><?= $filme['duracao'] ?></span></div>
            <div class="infoLinha"><span class="tituloInfo">Gênero</span><span class="valorInfo"><?= htmlspecialchars($filme['genero']) ?></span></div>
            <div class="infoLinha"><span class="tituloInfo">Nota Média</span><span class="valorInfo"><?= $filme['notaMedia'] ?> ⭐</span></div>
        </div>
    </div>

    <div id="comentariosBox" class="conteudoOculto">
        <div id="areaComentario">
            <textarea id="inputComentario" placeholder="Escreva um comentário..."></textarea>
            <button id="btnEnviarComentario">Enviar</button>
        </div>
        <div id="listaComentarios"></div>
    </div>

    <div id="trailerBox" class="conteudoOculto">
        <div class="imagem-principal" id="btnTrailer">
            <img id="trailerImg" src="<?= $filme['imagemTrailer'] ?>" alt="Trailer">
            <div class="botao-play">▶</div>
        </div>
    </div>
</div>
<?php include '../../rodape/rodape.php'; ?>
</body>
</html>