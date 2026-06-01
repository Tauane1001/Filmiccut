// pesquisa.js
// Script para a página de resultados

document.addEventListener('DOMContentLoaded', function() {
    // Pega o termo de busca da URL
    const params = new URLSearchParams(window.location.search);
    const busca = params.get('busca');
    
    // Preenche a barra de pesquisa com o termo buscado
    if (busca) {
        const barraPesquisa = document.getElementById('barraPesquisa');
        if (barraPesquisa) {
            barraPesquisa.value = busca;
        }
    }
    
    // Adiciona evento de busca na barra (Enter)
    const barraPesquisa = document.getElementById('barraPesquisa');
    if (barraPesquisa) {
        barraPesquisa.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const termo = this.value.trim();
                if (termo) {
                    window.location.href = `pesquisa.php?busca=${encodeURIComponent(termo)}`;
                }
            }
        });
    }
    
    // ==================== FUNÇÃO TOGGLE PARA OS BOTÕES + / ✓ ====================
    
    // Função para alternar entre adicionar e remover da lista
    function toggleListaButton(botao) {
        const span = botao.querySelector('span');
        const filmeId = botao.getAttribute('data-id');
        const filmeTitulo = botao.getAttribute('data-titulo');
        
        // Verifica se já está adicionado
        if (botao.classList.contains('adicionado')) {
            // REMOVER da lista
            botao.classList.remove('adicionado');
            span.textContent = '+';
            
            // Aqui você faz a requisição para REMOVER do banco
            /*
            fetch('remover_lista.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: filmeId, titulo: filmeTitulo })
            });
            */
        } else {
            // ADICIONAR à lista
            botao.classList.add('adicionado');
            span.textContent = '✓';
            
            // Aqui você faz a requisição para SALVAR no banco
            /*
            fetch('adicionar_lista.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: filmeId, titulo: filmeTitulo })
            });
            */
        }
    }
    
    // Adiciona evento de clique para todos os botões .btn-adicionar-lista
    function handleClick(event) {
        event.stopPropagation(); // Impede que o clique no botão ative o card
        toggleListaButton(this);
    }
    
    const botoesAdicionar = document.querySelectorAll('.btn-adicionar-lista');
    botoesAdicionar.forEach(botao => {
        botao.removeEventListener('click', handleClick);
        botao.addEventListener('click', handleClick);
    });
    
    // Se os cards forem carregados via AJAX no futuro, use esta função
    window.atualizarBotoesLista = function() {
        const novosBotoes = document.querySelectorAll('.btn-adicionar-lista');
        novosBotoes.forEach(botao => {
            botao.removeEventListener('click', handleClick);
            botao.addEventListener('click', handleClick);
        });
    };
});