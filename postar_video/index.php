<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca de Videos</title>
    <link rel="stylesheet" href="css/estilo_index.css">
</head>
<body>

<div class="pesquisa-container">
    <div class="header-actions">
        <h1 id="titulo">Biblioteca de Videos</h1>
        <a href="adicionar.php" class="btn-adicionar">+ Adicionar Video</a>
    </div>
    
    <div class="filtros">
        <button class="filtro-btn ativo" data-filtro="todos">Todos</button>
        <button class="filtro-btn" data-filtro="publicado">Publicados</button>
        <button class="filtro-btn" data-filtro="agendado">Agendados</button>
    </div>
    
    <div class="resultados-container" id="resultadosContainer">
        <?php
        $dados_file = 'informacoes_videos.json';
        $videos = [];
        
        if (file_exists($dados_file)) {
            $videos = json_decode(file_get_contents($dados_file), true);
            $videos = array_reverse($videos);
        }
        
        if (count($videos) > 0) {
            foreach ($videos as $video) {
                $status = $video['status'] ?? 'publicado';
                $data_exibicao = $video['data_publicacao'];
                $status_texto = ($status === 'agendado') ? 'Agendado para: ' . date('d/m/Y H:i', strtotime($data_exibicao)) : 'Publicado em: ' . date('d/m/Y H:i', strtotime($data_exibicao));
                $status_classe = ($status === 'agendado') ? 'status-agendado' : 'status-publicado';
                
                $tem_trailer = !empty($video['trailer_path']) && file_exists($video['trailer_path']);
                $tem_thumbnail = !empty($video['thumbnail_path']) && file_exists($video['thumbnail_path']);
                ?>
<div class="card-filme" data-status="<?php echo $status; ?>">
    <div class="card-imagem">
        <button class="btn-configuracao" 
                data-id="<?php echo $video['id']; ?>" 
                data-titulo="<?php echo addslashes($video['titulo']); ?>"
                onclick="event.stopPropagation(); toggleMenu(this)">
            ⚙️
        </button>
        
        <?php if ($tem_thumbnail): ?>
            <img src="<?php echo $video['thumbnail_path']; ?>" alt="Thumbnail" class="video-preview">
        <?php else: ?>
            <img src="https://placehold.co/320x180/2a1a45/9b4dff?text=Sem+Thumbnail" alt="Thumbnail" class="video-preview">
        <?php endif; ?>
    </div>
    
    <div class="card-info">
        <div class="card-titulo"><?php echo htmlspecialchars($video['titulo']); ?></div>
        
        <!-- BOTÕES EDITAR E EXCLUIR - DENTRO DO card-info -->
        <div class="botoes-acao">        
            <button class="config-option delete" onclick="deletarVideo('<?php echo $video['id']; ?>', '<?php echo addslashes($video['titulo']); ?>')">EXCLUIR</button>
            <button class="config-option edit" onclick="editarVideo('<?php echo $video['id']; ?>')">EDITAR</button>
        </div>
        
        <div class="card-linha">
            <div class="status-esquerda">
                <span class="status-badge <?php echo $status_classe; ?>">
                    <?php echo ($status === 'agendado') ? 'Agendado' : 'Publicado'; ?>
                </span>    
            </div>
            <div class="data-direita">
                <small><?php echo date('d/m/Y H:i', strtotime($data_exibicao)); ?></small>
            </div>
        </div>
    </div>
</div>
                <?php
            }
        } else {
            echo '<div class="nao-encontrado">Nenhum video encontrado. Clique em "Adicionar Video" para comecar.</div>';
        }
        ?>
    </div>
</div>

<!-- MODAL DE EXCLUSÃO - ESTILO VIDEO PLAYER -->
<div id="modalExclusao" class="modal-confirmacao" style="display: none;">
    <div class="modal-conteudo modal-video">
        <!-- Informações do vídeo -->
        <div class="modal-video-info">
            <h4>Excluir vídeo</h4>
            <p id="modalMensagemTexto">Deseja deletar o vídeo "<strong>nome</strong>"?</p>
        </div>

        <!-- Botões Não / Sim -->
        <div class="modal-botoes">
            <button id="btnCancelarModal" class="modal-btn cancelar">Cancelar</button>
            <button id="btnConfirmarModal" class="modal-btn excluir">Excluir</button>
        </div>
    </div>
</div>



<script src="script/script_index.js"></script>

</body>
</html>