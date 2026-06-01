// Filtros
function initFiltros() {
    const filtroBtns = document.querySelectorAll('.filtro-btn');
    const cards = document.querySelectorAll('.card-filme');
    if (filtroBtns.length === 0) return;
    filtroBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filtroBtns.forEach(b => b.classList.remove('ativo'));
            this.classList.add('ativo');
            const filtro = this.getAttribute('data-filtro');
            cards.forEach(card => {
                if (filtro === 'todos') card.style.display = 'block';
                else card.style.display = card.getAttribute('data-status') === filtro ? 'block' : 'none';
            });
        });
    });
}

// Alternar menu
function toggleMenu(button) {
    event.stopPropagation();
    const card = button.closest('.card-filme');
    const menu = card.querySelector('.botoes-acao');
    if (!menu) return;
    const isOpen = menu.style.display === 'flex';
    document.querySelectorAll('.botoes-acao').forEach(m => { m.style.display = 'none'; });
    document.querySelectorAll('.btn-configuracao').forEach(btn => { btn.textContent = '⚙️'; });
    if (!isOpen) {
        menu.style.display = 'flex';
        button.textContent = '❌';
    }
}

// Fechar menus ao clicar fora
document.addEventListener('click', function(event) {
    if (!event.target.closest('.btn-configuracao') && !event.target.closest('.botoes-acao')) {
        document.querySelectorAll('.botoes-acao').forEach(menu => { menu.style.display = 'none'; });
        document.querySelectorAll('.btn-configuracao').forEach(btn => { btn.textContent = '⚙️'; });
    }
});

// ========== TOAST (mensagens flutuantes) ==========
function exibirToast(mensagem, tipo = 'sucesso') {
    let toast = document.getElementById('toastNotificacao');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toastNotificacao';
        toast.className = 'toast';
        document.body.appendChild(toast);
    }
    
    toast.textContent = mensagem;
    toast.className = `toast ${tipo}`;
    toast.style.display = 'block';
    
    setTimeout(() => {
        toast.style.display = 'none';
    }, 3000);
}

// ========== FUNÇÕES DO MODAL ==========
function fecharModalExclusao() {
    const modal = document.getElementById('modalExclusao');
    if (modal) modal.style.display = 'none';
    currentDeleteId = null;
}

// ========== EXCLUSÃO COM MODAL E AJAX ==========
let currentDeleteId = null;

async function deletarVideo(id, titulo) {
    currentDeleteId = id;
    
    // Preenche o modal apenas com o título
    document.getElementById('modalMensagemTexto').innerHTML = `Deseja deletar o vídeo "<strong>${titulo}</strong>"?`;
    
    // Abre modal
    document.getElementById('modalExclusao').style.display = 'flex';
}

async function confirmarExclusaoAjax() {
    if (!currentDeleteId) return;
    
    const btnConfirmar = document.getElementById('btnConfirmarModal');
    const btnCancelar = document.getElementById('btnCancelarModal');
    
    if (btnConfirmar) {
        btnConfirmar.disabled = true;
        btnConfirmar.textContent = 'Deletando...';
    }
    if (btnCancelar) btnCancelar.disabled = true;
    
    try {
        // CORREÇÃO: mudar de deletar_video_ajax.php para deletar_video_json.php
        const response = await fetch(`deletar_video.php?id=${currentDeleteId}`);
        const resultado = await response.json();
        
        if (resultado.sucesso) {
            exibirToast(resultado.mensagem, 'sucesso');
            
            const botaoConfig = document.querySelector(`.btn-configuracao[data-id="${currentDeleteId}"]`);
            const cardParaRemover = botaoConfig?.closest('.card-filme');
            
            if (cardParaRemover) {
                cardParaRemover.remove();
            }
            
            if (document.querySelectorAll('.card-filme').length === 0) {
                const container = document.querySelector('.resultados-container');
                if (container) {
                    container.innerHTML = '<div class="nao-encontrado">Nenhum vídeo encontrado. Clique em "Adicionar Vídeo" para começar.</div>';
                }
            }
            
            fecharModalExclusao();
        } else {
            exibirToast(resultado.mensagem, 'erro');
            fecharModalExclusao();
        }
    } catch (erro) {
        console.error('Erro na exclusão:', erro);
        exibirToast('Erro ao conectar com o servidor', 'erro');
        fecharModalExclusao();
    } finally {
        if (btnConfirmar) {
            btnConfirmar.disabled = false;
            btnConfirmar.textContent = 'Excluir';
        }
        if (btnCancelar) btnCancelar.disabled = false;
    }
}
// Função para editar vídeo
function editarVideo(id) {
    window.location.href = 'editar_video.php?id=' + id;
}

// ========== CONFIGURAR EVENTOS (executa uma única vez) ==========
document.addEventListener('DOMContentLoaded', function() {
    initFiltros();
    
    const modal = document.getElementById('modalExclusao');
    const btnCancelar = document.getElementById('btnCancelarModal');
    const btnConfirmar = document.getElementById('btnConfirmarModal');
    
    if (btnCancelar) {
        btnCancelar.addEventListener('click', fecharModalExclusao);
    }
    
    if (btnConfirmar) {
        btnConfirmar.addEventListener('click', confirmarExclusaoAjax);
    }
    
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                fecharModalExclusao();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                fecharModalExclusao();
            }
        });
    }
});