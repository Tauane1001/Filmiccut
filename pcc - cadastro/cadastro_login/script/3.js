// Pegar o ID
const usuarioId = document.getElementById('usuarioId').value;
let fotoArquivo = null;
let fotoSelecionada = false; // Flag para saber se o usuário escolheu uma foto


const btnEnviar = document.getElementById('btnEnviar');
const btnSalvar = document.getElementById('btnSalvar');
const btnPular = document.getElementById('btnPular');
const inputFoto = document.getElementById('inputFoto');
const preview = document.getElementById('preview');

// Função para abrir o seletor de arquivo
btnEnviar.addEventListener('click', function(){
    inputFoto.click();
});

// Função para mostrar o preview da foto
inputFoto.addEventListener('change', function(e){
    const file = e.target.files[0];
    if (file.size > 2 * 1024 * 1024){
        alert('A imagem deve ter no máximo 2MB');
        return
    }
    if(file){
        fotoSelecionada = true;
        fotoArquivo = file;
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// FUNÇÃO PARA ENVIAR FOTO
function enviarFoto(nomeFoto, arquivo = null) {
    const formData = new FormData();
    
    if (arquivo) {
        formData.append('foto', arquivo);
        formData.append('nome_foto', nomeFoto);
    } else {
        formData.append('usar_padrao', 'true');
        formData.append('nome_foto', nomeFoto);
    }
    
    formData.append('usuario_id', usuarioId);

    fetch('php/salvar_foto.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso === true) {
            window.location.href = '../conta/perfil.php';
        } else {
            alert('Erro: ' + data.erro);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro na requisição');
    });
}




// Função para salvar a foto
btnSalvar.addEventListener('click', function(){
    if (fotoSelecionada && fotoArquivo) { // Usuário escolheu uma foto
        enviarFoto(null, fotoArquivo);
    }
    else { // Usuário não escolheu foto - salvar a padrão
        enviarFoto('fotoPadrao.png', null);
    }
});
// Função para pular
btnPular.addEventListener('click', function(){
        enviarFoto('fotoPadrao.png', null);
});