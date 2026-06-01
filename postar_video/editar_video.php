<?php
session_start();
// Seta o timezone para Brasil (São Paulo)
date_default_timezone_set('America/Sao_Paulo');
// Pastas de destino
$pasta_filmes = '../videos/filmes/';
$pasta_trailers = '../videos/trailer/';
$pasta_thumb = '../videos/thumb/';

// Criar pastas se não existirem
if (!file_exists($pasta_filmes)) {
    mkdir($pasta_filmes, 0755, true);
}
if (!file_exists($pasta_trailers)) {
    mkdir($pasta_trailers, 0755, true);
}
if (!file_exists($pasta_thumb)) {
    mkdir($pasta_thumb, 0755, true);
}

// Criar arquivo JSON para armazenar os dados
$dados_file = 'informacoes_videos.json';

$mensagem = '';
$tipo_mensagem = '';

// Verificar se o ID foi passado
$id = isset($_GET['id']) ? $_GET['id'] : (isset($_POST['id']) ? $_POST['id'] : null);

if (!$id) {
    $_SESSION['mensagem_erro'] = 'ID do vídeo não informado.';
    header('Location: index.php');
    exit;
}

// Carregar vídeos
if (!file_exists($dados_file)) {
    $_SESSION['mensagem_erro'] = 'Arquivo de dados não encontrado.';
    header('Location: index.php');
    exit;
}

$videos = json_decode(file_get_contents($dados_file), true);
$video_index = null;
$video = null;

foreach ($videos as $index => $v) {
    if ($v['id'] === $id) {
        $video_index = $index;
        $video = $v;
        break;
    }
}

if ($video === null) {
    $_SESSION['mensagem_erro'] = 'Vídeo não encontrado.';
    header('Location: index.php');
    exit;
}

// FUNÇÃO PARA PROCESSAR UPLOAD (SUBSTITUIÇÃO DE ARQUIVO)
function processar_upload_edicao($campo, $pasta_destino, $caminho_antigo = null) {
    if (isset($_FILES[$campo]) && $_FILES[$campo]['error'] === UPLOAD_ERR_OK) {
        // Se houver arquivo antigo, deleta
        if ($caminho_antigo && file_exists($caminho_antigo)) {
            unlink($caminho_antigo);
        }
        
        $ext = strtolower(pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION));
        $nome = uniqid() . '.' . $ext;
        $caminho = $pasta_destino . $nome;
        
        if (move_uploaded_file($_FILES[$campo]['tmp_name'], $caminho)) {
            return $caminho;
        }
    }
    return $caminho_antigo; // Retorna o caminho antigo se não houver novo upload
}

// Processar formulário da Etapa 1 (Editar informações básicas)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['etapa']) && $_POST['etapa'] === '1') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $tipo_envio = $_POST['tipo_envio'] ?? 'agora';
    
    if ($tipo_envio === 'agendar') {
        $data_publicacao = $_POST['data_agendamento'];
        $status = 'agendado';
    } else {
        $data_publicacao = date('Y-m-d H:i:s');
        $status = 'publicado';
    }
    
    // VALIDAÇÃO: Título e Descrição são obrigatórios
    if (empty($titulo)) {
        $mensagem = 'Por favor, preencha o titulo do video.';
        $tipo_mensagem = 'erro';
    } elseif (empty($descricao)) {
        $mensagem = 'Por favor, preencha a descrição do video.';
        $tipo_mensagem = 'erro';
    } else {
        $_SESSION['edit_temp'] = [
            'id' => $id,
            'titulo' => $titulo,
            'descricao' => $descricao,
            'tipo_envio' => $tipo_envio,
            'data_publicacao' => $data_publicacao,
            'status' => $status,
            'video_path_antigo' => $video['video_path'],
            'trailer_path_antigo' => $video['trailer_path'],
            'thumbnail_path_antigo' => $video['thumbnail_path'],
            'diretor' => $video['diretor'] ?? '',
            'roteristas' => $video['roteristas'] ?? [],
            'atores' => $video['atores'] ?? []
        ];
        
        header('Location: editar_video.php?etapa=2&id=' . $id);
        exit;
    }
}

// Processar formulário da Etapa 2 (Editar arquivos)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['etapa']) && $_POST['etapa'] === '2') {
    if (!isset($_SESSION['edit_temp'])) {
        header('Location: editar_video.php?id=' . $id);
        exit;
    }
    
    $dados = $_SESSION['edit_temp'];
    
    // Processa novos arquivos (se enviados, substitui; se não, mantém os antigos)
    $video_path = processar_upload_edicao('video_file', $pasta_filmes, $dados['video_path_antigo']);
    $trailer_path = processar_upload_edicao('trailer_file', $pasta_trailers, $dados['trailer_path_antigo']);
    $thumbnail_path = processar_upload_edicao('thumbnail_file', $pasta_thumb, $dados['thumbnail_path_antigo']);
    
    // Salva os caminhos na sessão para usar na etapa 3
    $_SESSION['edit_temp']['video_path'] = $video_path;
    $_SESSION['edit_temp']['trailer_path'] = $trailer_path;
    $_SESSION['edit_temp']['thumbnail_path'] = $thumbnail_path;
    
    // Redireciona para etapa 3
    header('Location: editar_video.php?etapa=3&id=' . $id);
    exit;
}

// Processar formulário da Etapa 3 (Diretor, Roteiristas, Atores)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['etapa']) && $_POST['etapa'] === '3') {
    if (!isset($_SESSION['edit_temp'])) {
        header('Location: editar_video.php?id=' . $id);
        exit;
    }
    
    $dados = $_SESSION['edit_temp'];
    
    // Pega os arrays de roteristas e atores
    $roteristas = isset($_POST['roteristas']) ? array_filter($_POST['roteristas']) : [];
    $atores = isset($_POST['atores']) ? array_filter($_POST['atores']) : [];
    $diretor = trim($_POST['diretor'] ?? '');
    
    // VALIDAÇÕES
    $erro = false;
    
    if (empty($diretor)) {
        $_SESSION['erro_etapa3'] = 'Por favor, informe o diretor do filme.';
        $erro = true;
    }
    
    if (empty($roteristas)) {
        $_SESSION['erro_etapa3'] = 'Por favor, informe pelo menos um roteirista.';
        $erro = true;
    }
    
    if (empty($atores)) {
        $_SESSION['erro_etapa3'] = 'Por favor, informe pelo menos um ator/atriz.';
        $erro = true;
    }
    
    if ($erro) {
        header('Location: editar_video.php?etapa=3&id=' . $id . '&erro=1');
        exit;
    }
    
    // Verificar se o status mudou de agendado para publicado
    $mudou_para_publicado = ($video['status'] == 'agendado' && $dados['status'] == 'publicado');
    
    // Atualizar o vídeo no array com todas as informações
    $videos[$video_index] = [
        'id' => $dados['id'],
        'titulo' => $dados['titulo'],
        'descricao' => $dados['descricao'],
        'video_path' => $dados['video_path'],
        'trailer_path' => $dados['trailer_path'],
        'thumbnail_path' => $dados['thumbnail_path'],
        'data_criacao' => $video['data_criacao'],
        'data_publicacao' => $mudou_para_publicado ? date('Y-m-d H:i:s') : $dados['data_publicacao'],
        'status' => $dados['status'],
        'diretor' => $diretor,
        'roteristas' => $roteristas,
        'atores' => $atores
    ];
    
    file_put_contents($dados_file, json_encode($videos, JSON_PRETTY_PRINT));
    
    // Limpa a sessão
    unset($_SESSION['edit_temp']);
    
    $_SESSION['mensagem_sucesso'] = 'Vídeo atualizado com sucesso!';
    header('Location: index.php');
    exit;
}

// Determinar qual etapa exibir (padrão = 1)
$etapa_atual = isset($_GET['etapa']) && $_GET['etapa'] == '2' ? '2' : (isset($_GET['etapa']) && $_GET['etapa'] == '3' ? '3' : '1');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Video</title>
    <link rel="stylesheet" href="css/style_adicionar.css">
</head>
<body>

<div class="form-container">

    <div class="header-top">
        <?php if ($etapa_atual == '2'): ?>
            <a href="editar_video.php?etapa=1&id=<?php echo $id; ?>" class="btn-voltar">🠔</a>
        <?php elseif ($etapa_atual == '3'): ?>
            <a href="editar_video.php?etapa=2&id=<?php echo $id; ?>" class="btn-voltar">🠔</a>
        <?php else: ?>
            <a href="index.php" class="btn-voltar">🠔</a>
        <?php endif; ?>
        <h1 id="titulo">Editar Video</h1>
    </div>

    <div class="tabs">
        <div class="tab-btn <?php echo $etapa_atual == '1' ? 'ativo' : ''; ?>">Informações</div>
        <div class="tab-btn <?php echo $etapa_atual == '2' ? 'ativo' : ''; ?>">Arquivos</div>
        <div class="tab-btn <?php echo $etapa_atual == '3' ? 'ativo' : ''; ?>">Detalhes</div>
    </div>
    
    <?php if (isset($_SESSION['erro_upload'])): ?>
    <div class="mensagem erro">
        <?php 
            echo $_SESSION['erro_upload'];
            unset($_SESSION['erro_upload']);
        ?>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['erro_etapa3'])): ?>
    <div class="mensagem erro">
        <?php 
            echo $_SESSION['erro_etapa3'];
            unset($_SESSION['erro_etapa3']);
        ?>
    </div>
    <?php endif; ?>
    
    <?php if ($mensagem): ?>
    <div class="mensagem <?php echo $tipo_mensagem; ?>">
        <?php echo $mensagem; ?>
    </div>
    <?php endif; ?>
    
    <!-- Etapa 1: Informações -->
    <div class="tab-content <?php echo $etapa_atual == '1' ? 'ativo' : ''; ?>">
        <div class="card-form">
            <form method="POST" action="" id="formEtapa1">
                <input type="hidden" name="etapa" value="1">
                <input type="hidden" name="id" value="<?php echo $video['id']; ?>">
                
                <div class="form-group">
                    <label>Titulo</label>
                    <input type="text" name="titulo" id="inputTitulo" value="<?php echo isset($_SESSION['edit_temp']['titulo']) ? htmlspecialchars($_SESSION['edit_temp']['titulo']) : htmlspecialchars($video['titulo']); ?>" required placeholder="Ex: Meu Video Incrivel">
                </div>
                
                <div class="form-group">
                    <label>Descrição</label>
                    <textarea name="descricao" id="descricao" placeholder="Digite uma descricao do video..." required><?php echo isset($_SESSION['edit_temp']['descricao']) ? htmlspecialchars($_SESSION['edit_temp']['descricao']) : htmlspecialchars($video['descricao']); ?></textarea>
                </div>
                
                <!-- Só mostra a parte de tipo de envio se o vídeo estiver AGENDADO -->
                <?php if ($video['status'] == 'agendado'): ?>
                <div class="form-group">
                    <label>Tipo de Envio</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="tipo_envio" value="agora" <?php 
                                $tipo_atual = isset($_SESSION['edit_temp']['tipo_envio']) ? $_SESSION['edit_temp']['tipo_envio'] : 'agendar';
                                echo $tipo_atual == 'agora' ? 'checked' : ''; 
                            ?>>Publicar agora
                        </label>
                        <label>
                            <input type="radio" name="tipo_envio" value="agendar" <?php 
                                $tipo_atual = isset($_SESSION['edit_temp']['tipo_envio']) ? $_SESSION['edit_temp']['tipo_envio'] : 'agendar';
                                echo $tipo_atual == 'agendar' ? 'checked' : ''; 
                            ?>>Agendar
                        </label>
                    </div>
                </div>
                
                <div class="campo-agendamento" id="campoAgendamento" style="display: <?php 
                    $tipo_atual = isset($_SESSION['edit_temp']['tipo_envio']) ? $_SESSION['edit_temp']['tipo_envio'] : 'agendar';
                    echo $tipo_atual == 'agendar' ? 'block' : 'none'; 
                ?>;">
                    <div class="form-group">
                        <label>Data e Hora do Agendamento</label>
                        <input type="datetime-local" name="data_agendamento" id="dataAgendamento" 
                            min="<?php echo date('Y-m-d\TH:i'); ?>"
                            max="2036-12-31T23:59"
                            step="60"
                            value="<?php 
                                $data_valor = isset($_SESSION['edit_temp']['data_publicacao']) ? $_SESSION['edit_temp']['data_publicacao'] : $video['data_publicacao'];
                                $timestamp = strtotime($data_valor);
                                echo $timestamp ? date('Y-m-d\TH:i', $timestamp) : '';
                            ?>">
                    </div>
                </div>
                <?php else: ?>
                    <!-- Se o vídeo está publicado, mostra apenas informação, sem opção de edição -->
                    <div class="form-group">
                        <label>Status</label>
                        <input type="text" value="Publicado" disabled style="opacity: 0.7;">
                    </div>
                <?php endif; ?>
                
                <button type="submit" class="btn-submit">PRÓXIMO</button>
            </form>
        </div>
    </div>
    
    <!-- Etapa 2: Vídeo, Trailer e Thumbnail -->
    <div class="tab-content <?php echo $etapa_atual == '2' ? 'ativo' : ''; ?>">
        <div class="card-form">
            <form method="POST" action="" enctype="multipart/form-data" id="formEtapa2">
                <input type="hidden" name="etapa" value="2">
                <input type="hidden" name="id" value="<?php echo $video['id']; ?>">
                
                <div class="form-group">
                    <label>Arquivo do Video (deixe em branco para manter o atual)</label>
                    <input type="file" name="video_file" id="video_file" accept="video/mp4,video/mpeg,video/quicktime,video/x-msvideo,video/webm">
                </div>
                
                <div class="preview-video" id="previewVideo" style="display: block; text-align: center;">
                    <video id="videoPreview" controls style="max-width: 100%; max-height: 200px;">
                        <?php if (!empty($video['video_path']) && file_exists($video['video_path'])): ?>
                            <source src="<?php echo $video['video_path']; ?>" type="video/mp4">
                        <?php endif; ?>
                    </video>
                </div>
                
                <div class="form-group">
                    <label>Arquivo do Trailer (deixe em branco para manter o atual)</label>
                    <input type="file" name="trailer_file" id="trailer_file" accept="video/mp4,video/mpeg,video/quicktime,video/x-msvideo,video/webm">
                </div>
                
                <div class="preview-trailer" id="previewTrailer" style="display: block; text-align: center;">
                    <video id="trailerPreview" controls style="max-width: 100%; max-height: 200px;">
                        <?php if (!empty($video['trailer_path']) && file_exists($video['trailer_path'])): ?>
                            <source src="<?php echo $video['trailer_path']; ?>" type="video/mp4">
                        <?php endif; ?>
                    </video>
                </div>
                
                <div class="form-group">
                    <label>Capa do Video (deixe em branco para manter a atual)</label>
                    <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/jpeg,image/png,image/jpg,image/webp">
                </div>
                
                <div class="preview-thumbnail" id="previewThumbnail" style="display: block; text-align: center;">
                    <img id="thumbPreview" src="<?php echo !empty($video['thumbnail_path']) && file_exists($video['thumbnail_path']) ? $video['thumbnail_path'] : ''; ?>" alt="Preview" style="max-width: 100%; max-height: 200px;">
                </div>            
                <button type="submit" class="btn-submit">PRÓXIMO</button>
            </form>
        </div>
    </div>

    <!-- Etapa 3: Informações adicionais (Diretor, Roteiristas, Atores) -->
    <div class="tab-content <?php echo $etapa_atual == '3' ? 'ativo' : ''; ?>">
        <div class="card-form">
            <form method="POST" action="" id="formEtapa3">
                <input type="hidden" name="etapa" value="3">
                <input type="hidden" name="id" value="<?php echo $video['id']; ?>">
                
                <div class="form-group">
                    <label>Diretor</label>
                    <input type="text" name="diretor" id="inputDiretor" 
                        value="<?php 
                            if (isset($_SESSION['edit_temp']['diretor'])) {
                                echo htmlspecialchars($_SESSION['edit_temp']['diretor']);
                            } elseif (isset($video['diretor'])) {
                                echo htmlspecialchars($video['diretor']);
                            }
                        ?>" 
                        required placeholder="Digite o nome do diretor">
                </div>

                <div class="form-group" id="roteristas-container">
                    <label>Roterista(s)</label>
                    <div class="campo-repetivel" id="roteristas-campos">
                        <?php 
                        // Carrega os roteristas da sessão ou do vídeo
                        $roteristas_lista = isset($_SESSION['edit_temp']['roteristas']) ? $_SESSION['edit_temp']['roteristas'] : (isset($video['roteristas']) ? $video['roteristas'] : ['']);
                        
                        foreach ($roteristas_lista as $index => $roterista):
                            if (empty($roterista) && $index > 0) continue;
                        ?>
                        <div class="campo-item" <?php echo $index > 0 ? 'style="margin-top: 10px;"' : ''; ?>>
                            <input type="text" name="roteristas[]" class="input-roterista" 
                                placeholder="Digite o nome do roterista" 
                                value="<?php echo htmlspecialchars($roterista); ?>"
                                style="flex: 1;">
                            <?php if ($index > 0): ?>
                                <button type="button" class="btn-remover" onclick="removerCampo(this)">X</button>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-adicionar" onclick="adicionarCampo('roteristas')">+</button>
                </div>
                
                <div class="form-group" id="atores-container">
                    <label>Ator / Atriz</label>
                    <div class="campo-repetivel" id="atores-campos">
                        <?php 
                        // Carrega os atores da sessão ou do vídeo
                        $atores_lista = isset($_SESSION['edit_temp']['atores']) ? $_SESSION['edit_temp']['atores'] : (isset($video['atores']) ? $video['atores'] : ['']);
                        
                        foreach ($atores_lista as $index => $ator):
                            if (empty($ator) && $index > 0) continue;
                        ?>
                        <div class="campo-item" <?php echo $index > 0 ? 'style="margin-top: 10px;"' : ''; ?>>
                            <input type="text" name="atores[]" class="input-ator" 
                                placeholder="Digite o nome do ator ou atriz" 
                                value="<?php echo htmlspecialchars($ator); ?>"
                                style="flex: 1;">
                            <?php if ($index > 0): ?>
                                <button type="button" class="btn-remover" onclick="removerCampo(this)">X</button>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn-adicionar" onclick="adicionarCampo('atores')">+</button>
                </div>
                
                <button type="submit" class="btn-submit">SALVAR ALTERAÇÕES</button>
            </form>
        </div>
    </div>
</div>

<script src="script/script_editar.js"></script>

</body>
</html>