<?php
// Este arquivo deve ser executado por um cron job a cada minuto
// Ou pode ser chamado via JavaScript a cada minuto

// Seta o timezone para Brasil (São Paulo)
date_default_timezone_set('America/Sao_Paulo');

// ... resto do código
$dados_file = 'informacoes_videos.json';

if (file_exists($dados_file)) {
    $videos = json_decode(file_get_contents($dados_file), true);
    $alterado = false;
    $agora = date('Y-m-d H:i:s');
    
    foreach ($videos as $index => $video) {
        if ($video['status'] === 'agendado' && $video['data_publicacao'] <= $agora) {
            $videos[$index]['status'] = 'publicado';
            $alterado = true;
        }
    }
    
    if ($alterado) {
        file_put_contents($dados_file, json_encode($videos, JSON_PRETTY_PRINT));
        echo "Videos atualizados: " . date('Y-m-d H:i:s');
    } else {
        echo "Nenhum video para atualizar";
    }
}