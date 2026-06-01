<?php
session_start();
require_once '../abrirFilme/paginas/filmes_detalhes.php';

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';
$termoBusca = $busca;
$resultados = [];

if (!empty($busca)) {
    $buscaNormalizada = normalizarTexto($busca);
    foreach ($filmesDetalhes as $id => $filme) {
        $tituloNormalizado = normalizarTexto($filme['titulo']);
        $generoNormalizado = normalizarTexto($filme['genero']);
        $direcaoNormalizada = normalizarTexto($filme['direcao']);
        
        if (strpos($tituloNormalizado, $buscaNormalizada) !== false ||
            strpos($generoNormalizado, $buscaNormalizada) !== false ||
            strpos($direcaoNormalizada, $buscaNormalizada) !== false) {
            $resultados[] = [
                'id' => $id,
                'titulo' => $filme['titulo'],
                'imagem' => $filme['imagemFundo'],
                'ano' => $filme['ano'],
                'notaMedia' => $filme['notaMedia'],
                'duracao' => $filme['duracao'],
                'classificacao' => 'Livre',
                'votos' => rand(1000, 500000)
            ];
        }
    }
}

function normalizarTexto($texto) {
    $texto = mb_strtolower($texto);
    $texto = preg_replace('/[áàãâä]/u', 'a', $texto);
    $texto = preg_replace('/[éèêë]/u', 'e', $texto);
    $texto = preg_replace('/[íìîï]/u', 'i', $texto);
    $texto = preg_replace('/[óòõôö]/u', 'o', $texto);
    $texto = preg_replace('/[úùûü]/u', 'u', $texto);
    $texto = preg_replace('/[ç]/u', 'c', $texto);
    return $texto;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultados da Busca - Ai Calica</title>
    <link rel="stylesheet" href="css/pesquisar.css">
</head>
<body>



<div class="pesquisa-container">
    <h1 id="titulo">
        <?php if (!empty($busca)): ?>
            Resultados para: "<?= htmlspecialchars($busca) ?>"
        <?php else: ?>
            Digite algo para buscar
        <?php endif; ?>
    </h1>
    
    <div class="resultados-container">
        <?php if (!empty($busca)): ?>
            <?php if (count($resultados) > 0): ?>
                <?php foreach ($resultados as $filme): ?>
                    <div class="card-filme">
                        <button class="btn-adicionar-lista" 
                            data-id="<?= $filme['id'] ?>" 
                            data-titulo="<?= addslashes($filme['titulo']) ?>">
                            <span>+</span>
                        </button>
                        
                        <div class="card-imagem" onclick="window.location.href='../abrirFilme/paginas/detalhe-filme.php?id=<?= $filme['id'] ?>'">
                            <img src="<?= htmlspecialchars($filme['imagem']) ?>" alt="<?= htmlspecialchars($filme['titulo']) ?>">
                        </div>
                        
                        <div class="card-info" onclick="window.location.href='../abrirFilme/paginas/detalhe-filme.php?id=<?= $filme['id'] ?>'">
                            <div class="card-titulo"><?= htmlspecialchars($filme['titulo']) ?></div>
                            
                            <!-- LINHA: ANO | CLASSIFICAÇÃO - DURAÇÃO | NOTA -->
                            <div class="card-linha">
                                <div class="card-linha-esquerda">
                                    <span class="ano"><?= $filme['ano'] ?></span>
                                    <span class="classificacao"><?= $filme['classificacao'] ?></span>
                                    <span class="duracao"> <?= $filme['duracao'] ?></span>
                                </div>
                                <div class="nota-texto">
                                    Nota <?= number_format($filme['notaMedia'], 1) ?>
                                    <span class="votos">(<?= number_format($filme['votos']) ?> votos)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="nao-encontrado">Nenhum filme encontrado para "<?= htmlspecialchars($busca) ?>".</p>
            <?php endif; ?>
        <?php else: ?>
            <p class="nao-encontrado">Digite um termo de busca na barra de pesquisa.</p>
        <?php endif; ?>
    </div>
</div>



<?php include '../rodape/rodape.php'; ?>
<script src="pesquisa.js"></script>
</body>
</html>