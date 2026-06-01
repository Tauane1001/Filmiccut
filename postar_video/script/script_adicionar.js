// RESET FORÇADO - Garante que o campo de arquivo seja limpo ao carregar a página
(function() {
    function limparCamposArquivo() {
        const campos = ['video_file', 'trailer_file', 'thumbnail_file'];
        campos.forEach(function(id) {
            const campo = document.getElementById(id);
            if (campo) {
                campo.value = '';
            }
        });
        console.log('Campos de arquivo resetados');
    }
    
    limparCamposArquivo();
    window.addEventListener('pageshow', limparCamposArquivo);
    document.addEventListener('DOMContentLoaded', limparCamposArquivo);
})();

// Mostrar/esconder campo de agendamento
function initAgendamento() {
    const radioAgora = document.querySelector('input[value="agora"]');
    const radioAgendar = document.querySelector('input[value="agendar"]');
    const campoAgendamento = document.getElementById('campoAgendamento');
    const dataAgendamento = document.getElementById('dataAgendamento');

    if (radioAgendar) {
        radioAgendar.addEventListener('change', function() {
            if (this.checked) {
                campoAgendamento.style.display = 'block';
                if (dataAgendamento) dataAgendamento.required = true;
            }
        });
    }

    if (radioAgora) {
        radioAgora.addEventListener('change', function() {
            if (this.checked) {
                campoAgendamento.style.display = 'none';
                if (dataAgendamento) dataAgendamento.required = false;
            }
        });
    }
}

// Preview do vídeo
function initPreviewVideo() {
    const videoFile = document.getElementById('video_file');
    const previewDiv = document.getElementById('previewVideo');
    const videoPreview = document.getElementById('videoPreview');

    if (videoFile) {
        videoFile.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const fileURL = URL.createObjectURL(this.files[0]);
                videoPreview.src = fileURL;
                previewDiv.style.display = 'flex';
                videoPreview.onloadedmetadata = function() {
                    URL.revokeObjectURL(fileURL);
                };
            } else {
                previewDiv.style.display = 'none';
                videoPreview.src = '';
            }
        });
    }
}

// Preview do trailer
function initPreviewTrailer() {
    const trailerFile = document.getElementById('trailer_file');
    const previewDiv = document.getElementById('previewTrailer');
    const trailerPreview = document.getElementById('trailerPreview');

    if (trailerFile) {
        trailerFile.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const fileURL = URL.createObjectURL(this.files[0]);
                trailerPreview.src = fileURL;
                previewDiv.style.display = 'flex';
                trailerPreview.onloadedmetadata = function() {
                    URL.revokeObjectURL(fileURL);
                };
            } else {
                previewDiv.style.display = 'none';
                trailerPreview.src = '';
            }
        });
    }
}

// Preview da thumbnail
function initPreviewThumbnail() {
    const thumbnailFile = document.getElementById('thumbnail_file');
    const previewDiv = document.getElementById('previewThumbnail');
    const thumbPreview = document.getElementById('thumbPreview');

    if (thumbnailFile) {
        thumbnailFile.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    thumbPreview.src = e.target.result;
                    previewDiv.style.display = 'flex';
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                previewDiv.style.display = 'none';
                thumbPreview.src = '';
            }
        });
    }
}

// Validação da Etapa 1
function initValidacaoEtapa1() {
    const formEtapa1 = document.getElementById('formEtapa1');
    const radioAgendar = document.querySelector('input[value="agendar"]');
    const dataAgendamento = document.getElementById('dataAgendamento');
    
    if (formEtapa1) {
        formEtapa1.addEventListener('submit', function(e) {
            const titulo = document.getElementById('inputTitulo').value.trim();
            const descricao = document.getElementById('descricao').value.trim();
            
            if (titulo === '') {
                e.preventDefault();
                alert('Por favor, insira o titulo do video');
                return false;
            }
            
            if (descricao === '') {
                e.preventDefault();
                alert('Por favor, insira a descrição do video');
                return false;
            }
            
            if (radioAgendar && radioAgendar.checked) {
                if (!dataAgendamento.value) {
                    e.preventDefault();
                    alert('Por favor, selecione a data e hora para agendamento');
                    return false;
                }
                
                const dataHoraAgendamento = new Date(dataAgendamento.value);
                const agora = new Date();
                
                if (dataHoraAgendamento <= agora) {
                    e.preventDefault();
                    alert('A data e hora do agendamento deve ser no futuro');
                    return false;
                }
            }
            
            return true;
        });
    }
}

// Validação da Etapa 2 (todos obrigatórios)
function initValidacaoEtapa2() {
    const formEtapa2 = document.getElementById('formEtapa2');
    
    if (formEtapa2) {
        formEtapa2.addEventListener('submit', function(e) {
            const videoInput = document.getElementById('video_file');
            const trailerInput = document.getElementById('trailer_file');
            const thumbnailInput = document.getElementById('thumbnail_file');
            
            if (!videoInput.files[0]) {
                e.preventDefault();
                alert('Por favor, selecione um arquivo de vídeo (obrigatório)');
                return false;
            }
            
            if (!trailerInput.files[0]) {
                e.preventDefault();
                alert('Por favor, selecione um arquivo de trailer (obrigatório)');
                return false;
            }
            
            if (!thumbnailInput.files[0]) {
                e.preventDefault();
                alert('Por favor, selecione uma imagem de thumbnail (obrigatória)');
                return false;
            }
            
            const maxSizeVideo = 200 * 1024 * 1024;
            if (videoInput.files[0].size > maxSizeVideo) {
                e.preventDefault();
                alert('O arquivo de vídeo não pode ultrapassar 200 MB.');
                return false;
            }
            
            const maxSizeTrailer = 200 * 1024 * 1024;
            if (trailerInput.files[0].size > maxSizeTrailer) {
                e.preventDefault();
                alert('O arquivo de trailer não pode ultrapassar 200 MB.');
                return false;
            }
            
            const maxSizeThumb = 10 * 1024 * 1024;
            if (thumbnailInput.files[0].size > maxSizeThumb) {
                e.preventDefault();
                alert('A imagem de thumbnail não pode ultrapassar 10 MB.');
                return false;
            }
            
            return true;
        });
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

// Inicializar
document.addEventListener('DOMContentLoaded', function() {
    initAgendamento();
    initPreviewVideo();
    initPreviewTrailer();
    initPreviewThumbnail();
    initValidacaoEtapa1();
    initValidacaoEtapa2();
    initValidacaoEtapa3();
});