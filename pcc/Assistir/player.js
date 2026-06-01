// player.js
// Script separado para o player

document.addEventListener('DOMContentLoaded', function() {
    const filme = window.filmeAtual;
    if (!filme) {
        console.error('Dados do filme não encontrados');
        return;
    }

    // ==================== PLAYER E AVALIAÇÃO ====================
    const video = document.getElementById('player');
    const modal = document.getElementById('modalAvaliacao');

    if (video) {
        video.addEventListener('ended', function() {
            if (window.usuarioLogado) {
                modal.style.display = 'flex';
            } else {
                alert('Faça login para avaliar este filme!');
            }
        });
    }

    // Enviar nota
    const btnEnviarNota = document.getElementById('btnEnviarNota');
    if (btnEnviarNota) {
        btnEnviarNota.addEventListener('click', function() {
            const nota = document.getElementById('notaFilme').value;
            if (!nota) {
                alert('Selecione uma nota!');
                return;
            }
            alert(`Obrigado pela avaliação! Nota ${nota}/10 registrada.`);
            modal.style.display = 'none';
        });
    }

    // Fechar modal
    const btnFecharModal = document.getElementById('btnFecharModal');
    if (btnFecharModal) {
        btnFecharModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }

    // Fechar modal clicando fora
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    }

    // ==================== COMENTÁRIOS ====================
    function carregarComentariosPlayer() {
        const container = document.getElementById('listaComentariosPlayer');
        if (!container) return;
        
        const comentarios = (window.comentariosDB && window.comentariosDB[filme.id]) || [];
        
        if (comentarios.length === 0) {
            container.innerHTML = '<p class="sem-comentarios">Nenhum comentário ainda. Seja o primeiro!</p>';
            return;
        }
        
        container.innerHTML = comentarios.map(c => `
            <div class="comentario-item">
                <div class="comentario-cabecalho">
                    <strong>${escapeHtml(c.usuario)}</strong>
                    <small>${c.data}</small>
                </div>
                <p class="comentario-texto">${escapeHtml(c.texto)}</p>
            </div>
        `).join('');
    }

    function adicionarComentarioPlayer() {
        const input = document.getElementById('inputComentarioPlayer');
        const texto = input.value.trim();
        
        if (!texto) {
            alert('Digite um comentário!');
            return;
        }
        
        if (!window.usuarioLogado) {
            alert('Faça login para comentar.');
            return;
        }
        
        const novoComentario = {
            usuario: window.usuarioLogado.nome,
            texto: texto,
            data: new Date().toLocaleDateString('pt-BR')
        };
        
        if (!window.comentariosDB[filme.id]) {
            window.comentariosDB[filme.id] = [];
        }
        window.comentariosDB[filme.id].push(novoComentario);
        
        input.value = '';
        carregarComentariosPlayer();
    }

    function escapeHtml(texto) {
        if (!texto) return '';
        return texto
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Carregar comentários ao iniciar
    carregarComentariosPlayer();

    // Botão de enviar comentário
    const btnEnviar = document.getElementById('btnEnviarComentarioPlayer');
    if (btnEnviar) {
        btnEnviar.addEventListener('click', adicionarComentarioPlayer);
    }

    // Enter para enviar comentário (Shift+Enter para nova linha)
    const textarea = document.getElementById('inputComentarioPlayer');
    if (textarea) {
        textarea.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                adicionarComentarioPlayer();
            }
        });
    }
});