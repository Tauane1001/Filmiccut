<?php
// Página simples que mostra os criadores seguidos (usa localStorage)
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<title>Meus Criadores favoritos</title>
<style>
    body {
        background: #0A0614;
        color: #F2F2FF;
        font-family: Arial, Helvetica, sans-serif;
        padding: 20px;
    }

    .container {
        width: 95%;
        max-width: 960px;
        margin: 20px auto;
    }

    .back {
        display: inline-block;
        margin-bottom: 18px;
        color: #FFC857;
        text-decoration: none;
    }

    .lista-criadores {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .criador-card {
        background: #1B1235;
        color: #F2F2FF;
        padding: 12px;
        border-radius: 10px;
        display: flex;
        gap: 12px;
        align-items: center;
        min-width: 220px;
    }

    .criador-avatar {
        width: 72px;
        height: 72px;
        border-radius: 10px;
        object-fit: cover;
    }

    .seguir-btn {
        background: #FFC857;
        color: #0A0614;
        border: none;
        padding: 8px 10px;
        border-radius: 8px;
        cursor: pointer;
    }

    .seguir-btn.seguindo {
        background: #120A26;
        color: #F2F2FF;
        border: 1px solid #444;
    }
</style>
</head>
<body>
<div class="container">
    <a class="back" href="telaInicial.php">← Voltar</a>
    <h1>Meus Criadores favoritos</h1>
    <div id="lista" class="lista-criadores"></div>
    <p id="vazio" style="color:#A9A3C2;display:none;margin-top:12px">Você não segue nenhum criador ainda.</p>
</div>
<script src="criadores.js"></script>
<script>
    // Renderiza a lista usando a função getSeguidos disponível em criadores.js
    function renderLista() {
        const listaEl = document.getElementById('lista');
        const vazio = document.getElementById('vazio');
        const seguidos = window.getSeguidos ? window.getSeguidos() : [];

        listaEl.innerHTML = '';

        if (!seguidos || seguidos.length === 0) {
            vazio.style.display = 'block';
            return;
        }

        vazio.style.display = 'none';

        seguidos.forEach(c => {
            const card = document.createElement('div');
            card.className = 'criador-card';

            const img = document.createElement('img');
            img.className = 'criador-avatar';
            img.src = c.avatar || 'https://via.placeholder.com/120?text=C';
            img.alt = c.name;

            const info = document.createElement('div');
            info.style.flex = '1';

            const h = document.createElement('h3');
            h.textContent = c.name || 'Sem nome';
            h.style.margin = '0 0 6px 0';
            h.style.fontSize = '16px';

            const p = document.createElement('p');
            p.textContent = c.bio || '';
            p.style.margin = '0 0 8px 0';
            p.style.fontSize = '13px';
            p.style.color = '#cfcfcf';

            const btn = document.createElement('button');
            btn.className = 'seguir-btn seguindo';
            btn.textContent = 'Deixar de seguir';
            btn.onclick = function () {
                if (confirm('Deixar de seguir ' + c.name + '?')) {
                    window.desseguirCriador && window.desseguirCriador(c.id);
                    renderLista();
                }
            };

            info.appendChild(h);
            info.appendChild(p);
            info.appendChild(btn);

            card.appendChild(img);
            card.appendChild(info);

            listaEl.appendChild(card);
        });
    }

    // espera o criadores.js inicializar (ele também renderiza a seção na página inicial)
    window.addEventListener('load', () => {
        // pequena espera para garantir que as funções estejam disponíveis
        setTimeout(renderLista, 150);
    });
</script>
</body>
</html>
