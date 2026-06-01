// Preview do Vídeo
const videoInput = document.getElementById('video_file');
if (videoInput) {
    videoInput.addEventListener('change', function() {
        const videoPreview = document.getElementById('videoPreview');
        const file = this.files[0];
        
        if (file) {
            const url = URL.createObjectURL(file);
            videoPreview.src = url;
            videoPreview.load();
            videoPreview.onloadeddata = () => URL.revokeObjectURL(url);
        }
    });
}

// Preview do Trailer
const trailerInput = document.getElementById('trailer_file');
if (trailerInput) {
    trailerInput.addEventListener('change', function() {
        const trailerPreview = document.getElementById('trailerPreview');
        const file = this.files[0];
        
        if (file) {
            const url = URL.createObjectURL(file);
            trailerPreview.src = url;
            trailerPreview.load();
            trailerPreview.onloadeddata = () => URL.revokeObjectURL(url);
        }
    });
}

// Preview da Thumbnail
const thumbInput = document.getElementById('thumbnail_file');
if (thumbInput) {
    thumbInput.addEventListener('change', function() {
        const thumbPreview = document.getElementById('thumbPreview');
        const file = this.files[0];
        
        if (file) {
            const url = URL.createObjectURL(file);
            thumbPreview.src = url;
            thumbPreview.onload = () => URL.revokeObjectURL(url);
        }
    });
}

// Controlar exibição do campo de agendamento e corrigir required
const radioAgendar = document.querySelector('input[value="agendar"]');
const radioAgora = document.querySelector('input[value="agora"]');
const campoAgendamento = document.getElementById('campoAgendamento');
const dataAgendamentoInput = document.getElementById('dataAgendamento');

if (radioAgendar && radioAgora && campoAgendamento && dataAgendamentoInput) {
    
    function toggleAgendamento() {
        if (radioAgendar.checked) {
            // Mostrar campo de agendamento
            campoAgendamento.style.display = 'block';
            dataAgendamentoInput.required = true;
            
            // Se não tiver data selecionada, sugerir data futura
            if (!dataAgendamentoInput.value) {
                const dataFutura = new Date();
                dataFutura.setMinutes(dataFutura.getMinutes() + 60);
                dataAgendamentoInput.value = dataFutura.toISOString().slice(0, 16);
            }
        } else {
            // Esconder campo de agendamento
            campoAgendamento.style.display = 'none';
            dataAgendamentoInput.required = false;
            
            // IMPORTANTE: Limpar o valor do campo para não enviar data antiga
            dataAgendamentoInput.value = '';
        }
    }
    
    radioAgendar.addEventListener('change', toggleAgendamento);
    radioAgora.addEventListener('change', toggleAgendamento);
    
    // Executar uma vez para garantir estado correto
    toggleAgendamento();
}

// CORREÇÃO: Garantir que ao enviar o formulário com "Publicar agora", 
// a data de publicação seja a data/hora atual do servidor
const formEtapa1 = document.getElementById('formEtapa1');
if (formEtapa1) {
    formEtapa1.addEventListener('submit', function(e) {
        // Se "Publicar agora" estiver selecionado
        if (radioAgora && radioAgora.checked) {
            // Criar um campo hidden com a data/hora atual do cliente
            const now = new Date();
            const ano = now.getFullYear();
            const mes = String(now.getMonth() + 1).padStart(2, '0');
            const dia = String(now.getDate()).padStart(2, '0');
            const hora = String(now.getHours()).padStart(2, '0');
            const minuto = String(now.getMinutes()).padStart(2, '0');
            const segundo = String(now.getSeconds()).padStart(2, '0');
            
            const dataHoraAtual = `${ano}-${mes}-${dia} ${hora}:${minuto}:${segundo}`;
            
            // Verificar se já existe um campo hidden, se não, criar
            let hiddenField = document.querySelector('input[name="data_publicacao_override"]');
            if (!hiddenField) {
                hiddenField = document.createElement('input');
                hiddenField.type = 'hidden';
                hiddenField.name = 'data_publicacao_override';
                formEtapa1.appendChild(hiddenField);
            }
            hiddenField.value = dataHoraAtual;
            
            console.log('Publicar agora - Data/Hora atual:', dataHoraAtual);
        }
    });
}

// ========== FUNÇÕES PARA ETAPA 3 (Diretor, Roteiristas, Atores) ==========

// Função para adicionar campos dinâmicos
function adicionarCampo(tipo) {
    let container;
    let campoClass;
    let placeholder;
    let camposName;
    
    if (tipo === 'roteristas') {
        container = document.getElementById('roteristas-campos');
        campoClass = 'input-roterista';
        placeholder = 'Digite o nome do roteirista';
        camposName = 'roteristas[]';
    } else if (tipo === 'atores') {
        container = document.getElementById('atores-campos');
        campoClass = 'input-ator';
        placeholder = 'Digite o nome do ator ou atriz';
        camposName = 'atores[]';
    } else {
        return;
    }
    
    const novoCampo = document.createElement('div');
    novoCampo.className = 'campo-item';
    novoCampo.style.display = 'flex';
    novoCampo.style.gap = '10px';
    novoCampo.style.marginTop = '10px';
    
    novoCampo.innerHTML = `
        <input type="text" name="${camposName}" class="${campoClass}" placeholder="${placeholder}" style="flex: 1;">
        <button type="button" class="btn-remover" onclick="removerCampo(this)">X</button>
    `;
    
    container.appendChild(novoCampo);
}

// Função para remover campos dinâmicos
function removerCampo(botao) {
    const campo = botao.parentElement;
    const container = campo.parentElement;
    
    // Não remove se for o último campo
    if (container.children.length > 1) {
        campo.remove();
    } else {
        alert('É necessário pelo menos um campo!');
    }
}

// Validação da Etapa 3
function initValidacaoEtapa3() {
    const formEtapa3 = document.getElementById('formEtapa3');
    
    if (formEtapa3) {
        formEtapa3.addEventListener('submit', function(e) {
            const diretor = document.getElementById('inputDiretor').value.trim();
            const roteristas = document.querySelectorAll('.input-roterista');
            const atores = document.querySelectorAll('.input-ator');
            
            if (diretor === '') {
                e.preventDefault();
                alert('Por favor, informe o diretor do filme');
                return false;
            }
            
            let temRoterista = false;
            roteristas.forEach(function(input) {
                if (input.value.trim() !== '') {
                    temRoterista = true;
                }
            });
            
            if (!temRoterista) {
                e.preventDefault();
                alert('Por favor, informe pelo menos um roteirista');
                return false;
            }
            
            let temAtor = false;
            atores.forEach(function(input) {
                if (input.value.trim() !== '') {
                    temAtor = true;
                }
            });
            
            if (!temAtor) {
                e.preventDefault();
                alert('Por favor, informe pelo menos um ator/atriz');
                return false;
            }
            
            return true;
        });
    }
}

// Inicializar validação da Etapa 3 quando a página carregar
document.addEventListener('DOMContentLoaded', function() {
    initValidacaoEtapa3();
});