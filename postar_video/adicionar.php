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
if (!file_exists($dados_file)) {
    file_put_contents($dados_file, json_encode([]));
}

$mensagem = '';
$tipo_mensagem = '';

// FUNÇÃO PARA PROCESSAR UPLOAD
function processar_upload($campo, $pasta_destino) {
    if (isset($_FILES[$campo]) && $_FILES[$campo]['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES[$campo]['name'], PATHINFO_EXTENSION));
        $nome = uniqid() . '.' . $ext;
        $caminho = $pasta_destino . $nome;
        
        if (move_uploaded_file($_FILES[$campo]['tmp_name'], $caminho)) {
            return $caminho;
        }
    }
    return '';
}

// FUNÇÃO PARA SALVAR VÍDEO NO JSON
function salvar_video($video_path, $trailer_path, $thumbnail_path, $dados, $dados_file) {
    $videos = json_decode(file_get_contents($dados_file), true);
    
    $novo_video = [
        'id' => uniqid(),
        'titulo' => $dados['titulo'],
        'descricao' => $dados['descricao'],
        'video_path' => $video_path,
        'trailer_path' => $trailer_path,
        'thumbnail_path' => $thumbnail_path,
        'data_criacao' => $dados['data_criacao'],
        'data_publicacao' => $dados['data_publicacao'],
        'status' => $dados['status'],
        'diretor' => $dados['diretor'] ?? '',
        'roteristas' => $dados['roteristas'] ?? [],
        'atores' => $dados['atores'] ?? []
    ];
 
    $videos[] = $novo_video;
    file_put_contents($dados_file, json_encode($videos, JSON_PRETTY_PRINT));
    
    return $novo_video;
}

// Processar formulário da Etapa 1
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['etapa']) && $_POST['etapa'] === '1') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $tipo_envio = $_POST['tipo_envio'] ?? 'agora';
    $data_criacao = date('Y-m-d H:i:s');
    
    if ($tipo_envio === 'agendar') {
        $data_publicacao = $_POST['data_agendamento'];
        $status = 'agendado';
    } else {
        $data_publicacao = $data_criacao;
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
        $_SESSION['video_temp'] = [
            'titulo' => $titulo,
            'descricao' => $descricao,
            'tipo_envio' => $tipo_envio,
            'data_publicacao' => $data_publicacao,
            'status' => $status,
            'data_criacao' => $data_criacao
        ];
        
        header('Location: adicionar.php?etapa=2');
        exit;
    }
}

// Processar formulário da Etapa 2 (vídeo, trailer e thumbnail)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['etapa']) && $_POST['etapa'] === '2') {
    if (!isset($_SESSION['video_temp'])) {
        header('Location: adicionar.php');
        exit;
    }
    
    $dados = $_SESSION['video_temp'];
    
    // Processa o vídeo (obrigatório)
    $video_path = processar_upload('video_file', $pasta_filmes);
    
    // Processa trailer (obrigatório)
    $trailer_path = processar_upload('trailer_file', $pasta_trailers);
    
    // Processa thumbnail (obrigatório)
    $thumbnail_path = processar_upload('thumbnail_file', $pasta_thumb);
    
    // VALIDAÇÕES
    $erro = false;
    
    if (empty($video_path)) {
        if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $erro_code = $_FILES['video_file']['error'];
            $mensagens_erro = [
                UPLOAD_ERR_INI_SIZE   => 'Vídeo excede o limite definido (upload_max_filesize).',
                UPLOAD_ERR_FORM_SIZE  => 'Vídeo excede o limite do formulário.',
                UPLOAD_ERR_PARTIAL    => 'Upload do vídeo parcial, tente novamente.',
                UPLOAD_ERR_NO_FILE    => 'Nenhum arquivo de vídeo enviado.',
                UPLOAD_ERR_NO_TMP_DIR => 'Pasta temporária ausente.',
                UPLOAD_ERR_CANT_WRITE => 'Falha ao gravar o vídeo no disco.',
                UPLOAD_ERR_EXTENSION  => 'Extensão PHP bloqueou o upload do vídeo.'
            ];
            $_SESSION['erro_upload'] = $mensagens_erro[$erro_code] ?? 'Erro desconhecido no upload do vídeo.';
        } else {
            $_SESSION['erro_upload'] = 'Por favor, selecione um arquivo de vídeo (obrigatório).';
        }
        $erro = true;
    }
    
    if (empty($trailer_path)) {
        if (isset($_FILES['trailer_file']) && $_FILES['trailer_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $_SESSION['erro_upload'] = 'Erro no upload do trailer. Tente novamente.';
        } else {
            $_SESSION['erro_upload'] = 'Por favor, selecione um arquivo de trailer (obrigatório).';
        }
        $erro = true;
    }
    
    if (empty($thumbnail_path)) {
        if (isset($_FILES['thumbnail_file']) && $_FILES['thumbnail_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $_SESSION['erro_upload'] = 'Erro no upload da thumbnail. Tente novamente.';
        } else {
            $_SESSION['erro_upload'] = 'Por favor, selecione uma imagem de thumbnail (obrigatória).';
        }
        $erro = true;
    }
    
    if ($erro) {
        header('Location: adicionar.php?etapa=2&erro=1');
        exit;
    }
    
    // Salva os caminhos dos arquivos na sessão para usar na etapa 3
    $_SESSION['video_path'] = $video_path;
    $_SESSION['trailer_path'] = $trailer_path;
    $_SESSION['thumbnail_path'] = $thumbnail_path;
    
    // Redireciona para etapa 3
    header('Location: adicionar.php?etapa=3');
    exit;
}

// Processar formulário da Etapa 3
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['etapa']) && $_POST['etapa'] === '3') {
    if (!isset($_SESSION['video_temp'])) {
        header('Location: adicionar.php');
        exit;
    }
    
    // Verifica se os arquivos estão na sessão (vindos da etapa 2)
    if (!isset($_SESSION['video_path']) || !isset($_SESSION['trailer_path']) || !isset($_SESSION['thumbnail_path'])) {
        header('Location: adicionar.php?etapa=2');
        exit;
    }
    
    $dados = $_SESSION['video_temp'];
    $video_path = $_SESSION['video_path'];
    $trailer_path = $_SESSION['trailer_path'];
    $thumbnail_path = $_SESSION['thumbnail_path'];
    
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
        header('Location: adicionar.php?etapa=3&erro=1');
        exit;
    }
    
    // Adiciona os novos campos à sessão
    $dados['diretor'] = $diretor;
    $dados['roteristas'] = $roteristas;
    $dados['atores'] = $atores;
    
    // Salva no JSON
    salvar_video($video_path, $trailer_path, $thumbnail_path, $dados, $dados_file);
    
    // Limpa a sessão
    unset($_SESSION['video_temp']);
    unset($_SESSION['video_path']);
    unset($_SESSION['trailer_path']);
    unset($_SESSION['thumbnail_path']);
    
    // Redireciona com mensagem de sucesso
    if ($dados['status'] === 'agendado') {
        $_SESSION['mensagem_sucesso'] = 'Vídeo agendado para ' . date('d/m/Y H:i', strtotime($dados['data_publicacao']));
    } else {
        $_SESSION['mensagem_sucesso'] = 'Vídeo publicado com sucesso!';
    }
    
    header('Location: index.php');
    exit;
}

// Determinar qual etapa exibir (padrão = 1)
if (isset($_GET['etapa']) && $_GET['etapa'] == '2') {
    $etapa_atual = '2';
} elseif (isset($_GET['etapa']) && $_GET['etapa'] == '3') {
    $etapa_atual = '3';
} else {
    $etapa_atual = '1';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Video</title>
    <link rel="stylesheet" href="css/style_adicionar.css">
</head>
<body>

<div class="form-container">

    <div class="header-top">
        <?php if ($etapa_atual == '2'): ?>
            <a href="adicionar.php?etapa=1" class="btn-voltar">🠔</a>
        <?php elseif ($etapa_atual == '3'): ?>
            <a href="adicionar.php?etapa=2" class="btn-voltar">🠔</a>
        <?php else: ?>
            <a href="index.php" class="btn-voltar">🠔</a>
        <?php endif; ?>
        <h1 id="titulo">Adicionar Novo Video</h1>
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
                
                <div class="form-group">
                    <label>Titulo</label>
                    <input type="text" name="titulo" id="inputTitulo" value="<?php echo isset($_SESSION['video_temp']['titulo']) ? htmlspecialchars($_SESSION['video_temp']['titulo']) : ''; ?>" required placeholder="Digite o titulo">
                </div>
                
                <div class="form-group">
                    <label>Descrição</label>
                    <textarea name="descricao" id="descricao" placeholder="Digite uma descricao do video..." required><?php echo isset($_SESSION['video_temp']['descricao']) ? htmlspecialchars($_SESSION['video_temp']['descricao']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Tipo de Envio</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="tipo_envio" value="agora" <?php echo (!isset($_SESSION['video_temp']) || $_SESSION['video_temp']['tipo_envio'] == 'agora') ? 'checked' : ''; ?>>Publicar agora
                        </label>
                        <label>
                            <input type="radio" name="tipo_envio" value="agendar" <?php echo (isset($_SESSION['video_temp']) && $_SESSION['video_temp']['tipo_envio'] == 'agendar') ? 'checked' : ''; ?>>Agendar
                        </label>
                    </div>
                </div>
                
                <div class="campo-agendamento" id="campoAgendamento" style="display: <?php echo (isset($_SESSION['video_temp']) && $_SESSION['video_temp']['tipo_envio'] == 'agendar') ? 'block' : 'none'; ?>;">
                    <div class="form-group">
                        <label>Data e Hora do Agendamento</label>
                        <input type="datetime-local" name="data_agendamento" id="dataAgendamento" 
                            min="<?php echo date('Y-m-d\TH:i'); ?>"
                            max="2036-12-31T23:59"
                            step="60"
                            value="<?php 
                                $data_valor = isset($_SESSION['video_temp']['data_publicacao']) && $_SESSION['video_temp']['tipo_envio'] == 'agendar' ? $_SESSION['video_temp']['data_publicacao'] : '';
                                $timestamp = strtotime($data_valor);
                                echo $timestamp ? date('Y-m-d\TH:i', $timestamp) : '';
                            ?>">
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">PRÓXIMO</button>
            </form>
        </div>
    </div>
    
    <!-- Etapa 2: Vídeo, Trailer e Thumbnail -->
    <div class="tab-content <?php echo $etapa_atual == '2' ? 'ativo' : ''; ?>">
        <div class="card-form">
            <form method="POST" action="" enctype="multipart/form-data" id="formEtapa2">
                <input type="hidden" name="etapa" value="2">
                
                <div class="form-group">
                    <label>Arquivo do Video</label>
                    <input type="file" name="video_file" id="video_file" accept="video/mp4,video/mpeg,video/quicktime,video/x-msvideo,video/webm" required>
                </div>
                
                <div class="preview-video" id="previewVideo">
                    <video id="videoPreview" controls></video>
                </div>
                
                <div class="form-group">
                    <label>Arquivo do Trailer</label>
                    <input type="file" name="trailer_file" id="trailer_file" accept="video/mp4,video/mpeg,video/quicktime,video/x-msvideo,video/webm" required>
                </div>
                
                <div class="preview-trailer" id="previewTrailer">
                    <video id="trailerPreview" controls></video>
                </div>
                
                <div class="form-group">
                    <label>Capa do Video</label>
                    <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/jpeg,image/png,image/jpg,image/webp" required>
                </div>
                
                <div class="preview-thumbnail" id="previewThumbnail">
                    <img id="thumbPreview" src="" alt="Preview">
                </div>
                
                <button type="submit" class="btn-submit">PRÓXIMO</button>
            </form>
        </div>
    </div>

    <!-- Etapa 3: Informações adicionais -->
    <div class="tab-content <?php echo $etapa_atual == '3' ? 'ativo' : ''; ?>">
        <div class="card-form">
            <form method="POST" action="" id="formEtapa3">
                <input type="hidden" name="etapa" value="3">
                
                <div class="form-group">
                    <label>Diretor</label>
                    <input type="text" name="diretor" id="inputDiretor" value="<?php echo isset($_SESSION['video_temp']['diretor']) ? htmlspecialchars($_SESSION['video_temp']['diretor']) : ''; ?>" required placeholder="Digite o nome do diretor">
                </div>

                <div class="form-group" id="roteristas-container">
                    <label>Roterista(s)</label>
                    <div class="campo-repetivel" id="roteristas-campos">
                        <div class="campo-item">
                            <input type="text" name="roteristas[]" class="input-roterista" placeholder="Digite o nome do roterista" value="<?php echo isset($_SESSION['video_temp']['roteristas'][0]) ? htmlspecialchars($_SESSION['video_temp']['roteristas'][0]) : ''; ?>">
                        </div>
                    </div>
                    <button type="button" class="btn-adicionar" onclick="adicionarCampo('roteristas')">+</button>
                </div>
                
                <div class="form-group" id="atores-container">
                    <label>Ator / Atriz</label>
                    <div class="campo-repetivel" id="atores-campos">
                        <div class="campo-item">
                            <input type="text" name="atores[]" class="input-ator" placeholder="Digite o nome do ator ou atriz" value="<?php echo isset($_SESSION['video_temp']['atores'][0]) ? htmlspecialchars($_SESSION['video_temp']['atores'][0]) : ''; ?>">
                        </div>
                    </div>
                    <button type="button" class="btn-adicionar" onclick="adicionarCampo('atores')">+</button>
                </div>
                
                    <button type="submit" class="btn-submit">FINALIZAR</button>

            </form>
        </div>
    </div>
</div>

<script src="script/script_adicionar.js"></script>

</body>
</html>