// detalhe-filme.js

document.addEventListener('DOMContentLoaded', function() {
    const filme = window.filmeAtual;
    if (!filme) return;

    // Abas
    const abas = document.querySelectorAll('.itensSelecao');
    const descricaoBox = document.getElementById('descricaoBox');
    const comentariosBox = document.getElementById('comentariosBox');
    const trailerBox = document.getElementById('trailerBox');

    function mostrarAba(aba) {
        descricaoBox.classList.add('conteudoOculto');
        comentariosBox.classList.add('conteudoOculto');
        trailerBox.classList.add('conteudoOculto');
        descricaoBox.classList.remove('conteudoAtivo');
        comentariosBox.classList.remove('conteudoAtivo');
        trailerBox.classList.remove('conteudoAtivo');

        if (aba === 'descricao') {
            descricaoBox.classList.remove('conteudoOculto');
            descricaoBox.classList.add('conteudoAtivo');
        } else if (aba === 'comentarios') {
            comentariosBox.classList.remove('conteudoOculto');
            comentariosBox.classList.add('conteudoAtivo');
            carregarComentarios();
        } else if (aba === 'trailer') {
            trailerBox.classList.remove('conteudoOculto');
            trailerBox.classList.add('conteudoAtivo');
        }

        abas.forEach(a => a.classList.remove('ativo'));
        const ativa = Array.from(abas).find(a => a.dataset.aba === aba);
        if (ativa) ativa.classList.add('ativo');
    }

    abas.forEach(aba => {
        aba.addEventListener('click', () => mostrarAba(aba.dataset.aba));
    });

// Assistir
document.getElementById('botaoFilme')?.addEventListener('click', () => {
    if (filme.id) window.location.href = `../../Assistir/player.php?id=${filme.id}`;
    else alert('Vídeo indisponível');
});

// Trailer - abre no player (apenas para arquivos .mp4)
document.getElementById('btnTrailer')?.addEventListener('click', () => {
    if (filme.urlTrailer) {
        window.location.href = `../../Assistir/player.php?trailer=${filme.id}`;
    } else {
        alert('Trailer indisponível');
    }
});

    // Comentários
    function carregarComentarios() {
        const lista = document.getElementById('listaComentarios');
        const comentarios = (window.comentariosDB && window.comentariosDB[filme.id]) || [];
        if (comentarios.length === 0) {
            lista.innerHTML = '<p>Nenhum comentário ainda. Seja o primeiro!</p>';
            return;
        }
        lista.innerHTML = comentarios.map(c => `<div class="comentario"><strong>${c.usuario}</strong> <small>${c.data}</small><p>${c.texto}</p></div>`).join('');
    }

    function adicionarComentario() {
        const input = document.getElementById('inputComentario');
        const texto = input.value.trim();
        if (!texto) return alert('Digite um comentário!');
        if (!window.usuarioLogado) return alert('Faça login para comentar.');
        
        if (!window.comentariosDB[filme.id]) window.comentariosDB[filme.id] = [];
        window.comentariosDB[filme.id].push({
            usuario: window.usuarioLogado.nome,
            texto: texto,
            data: new Date().toLocaleDateString()
        });
        input.value = '';
        carregarComentarios();
    }

    document.getElementById('btnEnviarComentario')?.addEventListener('click', adicionarComentario);
});