<?php
header('Content-Type: application/json');

$dados_file = 'informacoes_videos.json';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID não informado']);
    exit;
}

$id = $_GET['id'];

if (!file_exists($dados_file)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Arquivo não encontrado']);
    exit;
}

$videos = json_decode(file_get_contents($dados_file), true);
$indice_encontrado = null;

foreach ($videos as $indice => $video) {
    if ($video['id'] === $id) {
        $indice_encontrado = $indice;
        break;
    }
}

if ($indice_encontrado === null) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Vídeo não encontrado']);
    exit;
}

$video = $videos[$indice_encontrado];

// Deleta arquivos físicos (ajuste os paths se necessário)
$paths = [
    $video['video_path'] ?? '',
    $video['trailer_path'] ?? '',
    $video['thumbnail_path'] ?? ''
];

foreach ($paths as $path) {
    if (!empty($path) && file_exists($path)) {
        unlink($path);
    }
}

// Remove do array e salva
array_splice($videos, $indice_encontrado, 1);
file_put_contents($dados_file, json_encode($videos, JSON_PRETTY_PRINT));

echo json_encode(['sucesso' => true, 'mensagem' => 'Vídeo deletado com sucesso']);
?>