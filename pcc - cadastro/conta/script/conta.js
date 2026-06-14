const btnFoto = document.querySelector('.editar_foto');
const btnConta = document.querySelector('.editar_conta');
const inputFotoModal = document.getElementById('inputFotoModal');
const previewFotoModal = document.getElementById('previewFotoModal');
const btnSalvarFoto = document.querySelector('#modalEditarFoto .salvar_edicao'); // Botão salvar do modal de foto
let fotoArquivo = null;
let fotoSelecionada = false;
let modalPrecisaConfirmar = true;

// Pega o ID do usuário do atributo data
const usuarioId = document.getElementById('usuarioId')?.value || document.querySelector('.info-usuario')?.dataset?.usuarioId;

// MOSTRAR/ESCONDER AO CLICAR NO EDITAR
function toggleEditar(button,event) {
    event.stopPropagation();
    const botoesEditar = button.closest('.info-usuario').querySelector('.botoes-editar');
    
    
    const isOpen = botoesEditar.style.display === 'flex';
    
    // Fecha todos os menus abertos
    document.querySelectorAll('.botoes-editar').forEach(menu => {
        menu.style.display = 'none';
    });
    document.querySelectorAll('.btn-editar').forEach(btn => {
        btn.textContent = '🖌️';
    });
    
    if (!isOpen) {
        botoesEditar.style.display = 'flex';
        button.textContent = '❌';
    }
}

// FECHAR MENUS AO CLICAR FORA
document.addEventListener('click', function(event){
    if(!event.target.closest('.btn-editar') && !event.target.closest('.botoes-editar')){
        document.querySelectorAll('.botoes-editar').forEach(menu =>{
            menu.style.display = 'none';
        });
        document.querySelectorAll('.btn-editar').forEach(btn =>{
            btn.textContent = '🖌️';
        })
    }
})


// ==== FUNÇÃO ABRIR MODAL ====
function abrirModal(modalId) {
    

    const modal = document.getElementById(modalId);
    if (modal){
        modal.style.display = 'flex';
        overlay.style.display = 'block';
        document.body.style.overflow = 'hidden';
    } 
}

// ==== FUNÇÃO FECHAR MODAL ====
function fecharModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.style.display = 'none';

    // Se não tem mais nenhum modal aberto, esconde overlay
    const modaisAbertos = document.querySelectorAll('.modal[style*="flex"]');
    if (modaisAbertos.length === 0) {
        overlay.style.display = 'none';
        document.body.style.overflow = ''; // Libera scroll
    }

    currentDeleteId = null;
}

// ==== FUNÇÃO FECHAR TODOS MODAIS ====
function fecharTodosModais() {
    document.querySelectorAll('.modal').forEach(modal => {
        modal.style.display = 'none';
    });
    overlay.style.display = 'none';
    document.body.style.overflow = '';
    currentDeleteId = null;
}

// ABRIR MODAIS
btnFoto?.addEventListener('click', () => {
    abrirModal('modalEditarFoto');
});

btnConta?.addEventListener('click', () => {
    abrirModal('modalEditarConta');
});

// BOTAO CANCELAR_EDICAO
document.querySelectorAll('.cancelar_edicao').forEach(btn => {
    btn.addEventListener('click', () => {
        const modal = btn.closest('.modal');
        if (modal) fecharModal(modal.id);
    });
});

// CASO APERTAR NO BOTÃO F5
window.addEventListener('beforeunload', function(e) {
    const modalAberto = document.querySelector('.modal[style*="flex"]');
    if (modalAberto && modalPrecisaConfirmar) {
        e.preventDefault();
        e.returnValue = 'Você tem um modal aberto. Tem certeza que quer atualizar?';
        return 'Você tem um modal aberto. Tem certeza que quer atualizar?';
    }
});



// ======== ALTERAR FOTO DE PERFIL =======
previewFotoModal?.addEventListener('click', function(){
    inputFotoModal?.click();
})

// QUANDO SELECIONAR O FOTO
if(inputFotoModal){
    inputFotoModal.addEventListener('change', function(e){
       const file = e.target.files[0];
        if (!file) return;
    
        if (file.size > 2 * 1024 * 1024){
            alert('A imagem deve ter no máximo 2MB');
            return
        }

        if(file){
            fotoSelecionada = true;
            fotoArquivo = file;
            const reader = new FileReader();
            reader.onload = function(event) {
                previewFotoModal.src = event.target.result;
            };
            reader.readAsDataURL(file);
        }
    
    })
}

//======= BOTÃO SALVAR EDIÇÃO FOTO =========

function enviarFoto(file) {
    const formData = new FormData();
    formData.append('foto', file);
    formData.append('usuario_id', usuarioId);
    fetch('php/editar_foto.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            alert('Foto atualizada!');
            modalPrecisaConfirmar = false;
            location.reload();
            fecharModal('modalEditarFoto');
            fotoSelecionada = false;
            fotoArquivo = null;
        } else {
            alert('Erro: ' + data.mensagem);
        }
    })
    .catch(error => {
        alert('Erro ao enviar');
    });
}

btnSalvarFoto?.addEventListener('click', function() {
    // Aqui você chama a função de upload
    enviarFoto(fotoArquivo);
});


// =================== EDITAR CONTA ==================
const modalConta = document.getElementById('modalEditarConta');
const inputNome = document.getElementById('editarNome');
const inputSenha = document.getElementById('editarSenha');
const inputConfirmarSenha = document.getElementById('editarConfirmarSenha');
const btnAlterarSenha = document.getElementById('btnAlterarSenha');
const confirmarSenhaDiv = document.getElementById('confirmarSenhaDiv');
const mensagemAlteracaoDiv = document.getElementById('mensagemAlteracao');
const btnConfirmarNome = document.getElementById('confirmarAlteracaoNome');
const btnCancelarNome = document.getElementById('cancelarAlteracaoNome');

let nomeOriginal = inputNome.value;
let nomeAlterado = false;
let nomeAlteradoConfirmado = false;  
let bloqueioNome = false;


// Verificar se o nome está bloqueado (ao carregar a página)
fetch(`php/verificar_bloqueio_nome.php?usuario_id=${usuarioId}`)
    .then(response => response.json())
    .then(data => {
        if (data.bloqueado) {
            bloqueioNome = true;
            inputNome.disabled = true;
            inputNome.title = 'Só poderá alterar o nome novamente em ' + data.dias_restantes + ' dias';
        }
    });

// BOTÃO ALTERAR SENHA
btnAlterarSenha?.addEventListener('click', function() {
    inputSenha.disabled = false;
    confirmarSenhaDiv.style.display = 'block';
    btnAlterarSenha.style.display = 'none';
});

// DETECTAR ALTERAÇÃO DO NOME
inputNome?.addEventListener('input', function() {
    if (inputNome.value !== nomeOriginal && !bloqueioNome) {
        nomeAlterado = true;
    } else {
        nomeAlterado = false;
    }
});


// CONFIRMAÇÃO DA ALTERAÇÃO NOME
btnConfirmarNome?.addEventListener('click', function() {
    nomeAlteradoConfirmado = true;
    fecharModal('modalConfirmacaoNome');
});

// CANCELAR ALTERAÇÃO NOME
btnCancelarNome?.addEventListener('click', function() {
    inputNome.value = nomeOriginal;
    nomeAlterado = false;
    nomeAlteradoConfirmado = false;
    fecharModal('modalConfirmacaoNome');
});



//======= BOTÃO SALVAR EDIÇÃO CONTA =========
const btnSalvarConta = document.querySelector('#modalEditarConta .salvar_edicao');

btnSalvarConta?.addEventListener('click', function() {
    if (nomeAlterado === true && nomeAlteradoConfirmado === false) {
        abrirModal('modalConfirmacaoNome');
        return;
    }
    
    const formData = new FormData();
    formData.append('usuario_id', usuarioId);
    formData.append('nome', inputNome.value);
    
    // Só envia senha se foi alterada
    if (inputSenha.disabled === false && inputSenha.value) {
        if (inputSenha.value !== inputConfirmarSenha.value) {
            alert('As senhas não coincidem');
            return;
        }
        formData.append('senha', inputSenha.value);
    }
    
    formData.append('nome_alterado', nomeAlterado && !bloqueioNome);
    
    fetch('php/editar_conta.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            alert('Conta atualizada com sucesso!');
            modalPrecisaConfirmar = false;
            location.reload();
        } else {
            alert('Erro: ' + data.erro);
        }
    });
});

