// Arquivo: Telainicial/criadores.js
// Responsável por: gerenciar a lista de criadores seguidos no cliente (localStorage),
// fornecer funções públicas `seguirCriador` e `desseguirCriador` e renderizar
// uma seção simples na página inicial com um criador fictício para testes.

document.addEventListener('DOMContentLoaded', () => {
    // Chave usada no localStorage para persistir os criadores seguidos
    const KEY = 'meus_criadores_seguidos';

    // Retorna array com os criadores seguidos (ou array vazio se não existir)
    function getSeguidos(){
        try{
            return JSON.parse(localStorage.getItem(KEY)) || [];
        }catch(e){
            return [];
        }
    }

    // Salva o array de criadores seguidos no localStorage
    function saveSeguidos(arr){
        localStorage.setItem(KEY, JSON.stringify(arr));
    }

    // Verifica se um determinado id de criador já está na lista de seguidos
    function estaSeguido(id){
        return getSeguidos().some(c => c.id === id);
    }

    // Função pública: adiciona um criador à lista de seguidos
    // `data` pode conter `name`, `avatar`, `bio` e será armazenado junto ao id
    window.seguirCriador = function(id, data){
        const seguidos = getSeguidos();
        if (!seguidos.some(c => c.id === id)){
            seguidos.push(Object.assign({id}, data || {}));
            saveSeguidos(seguidos);
            renderSection(); // atualiza a renderização na página inicial
        }
    }

    // Função pública: remove um criador dos seguidos
    window.desseguirCriador = function(id){
        let seguidos = getSeguidos();
        seguidos = seguidos.filter(c => c.id !== id);
        saveSeguidos(seguidos);
        renderSection(); // atualiza a renderização na página inicial
    }

    // Renderiza (ou injeta) a seção "Meus Criadores favoritos" logo após o carrossel
    // - Se a seção não existir, ela é criada dinamicamente
    // - Mostramos sempre um criador fictício para facilitar testes locais
    function renderSection(){
        const carousel = document.querySelector('.carousel');
        if(!carousel) return;

        // recupera ou cria a seção que conterá os cards
        let section = document.getElementById('meus-criadores-section');
        if(!section){
            section = document.createElement('section');
            section.id = 'meus-criadores-section';
            section.innerHTML = `<h2 class="titulo">Meus Criadores favoritos</h2><div class="lista-criadores"></div>`;
            carousel.insertAdjacentElement('afterend', section);
        }

        const lista = section.querySelector('.lista-criadores');
        lista.innerHTML = '';

        // Criador fictício que aparece sempre para testes locais (não depende do servidor)
        const fake = {
            id: 'fake-creator-1',
            name: 'Canal Teste',
            avatar: 'https://via.placeholder.com/120?text=C',
            bio: 'Criador fictício para teste.'
        };

        // Lista de candidatos a mostrar: o fake primeiro, depois os seguidos reais (sem duplicar)
        const candidatos = [fake].concat(getSeguidos().filter(c => c.id !== fake.id));

        // Cria um card para cada candidato (seguido ou não) com botão de seguir/desseguir
        candidatos.forEach(c => {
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
            p.style.color = '#A9A3C2';

            const btn = document.createElement('button');
            btn.className = 'seguir-btn';
            btn.dataset.id = c.id;

            // Atualiza o comportamento e aparência do botão conforme o estado de follow
            function updateBtn(){
                if(estaSeguido(c.id)){
                    btn.textContent = 'Seguindo';
                    btn.classList.add('seguindo');
                    btn.onclick = () => {
                        // confirma e remove o seguidor
                        if(confirm('Deseja deixar de seguir ' + c.name + '?')){
                            desseguirCriador(c.id);
                        }
                    };
                } else {
                    btn.textContent = 'Seguir';
                    btn.classList.remove('seguindo');
                    btn.onclick = () => {
                        // adiciona o seguidor e atualiza o botão
                        seguirCriador(c.id, {name: c.name, avatar: c.avatar, bio: c.bio});
                        updateBtn();
                    };
                }
            }

            updateBtn();

            info.appendChild(h);
            info.appendChild(p);
            info.appendChild(btn);

            card.appendChild(img);
            card.appendChild(info);

            lista.appendChild(card);
        });
    }

    // exposições para uso em outras páginas
    window.getSeguidos = getSeguidos;

    renderSection();
});
