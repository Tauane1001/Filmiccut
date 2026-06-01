// cadastro.js
document.addEventListener('DOMContentLoaded', function() {
    
    // ==================== CADASTRO ====================
    const formCadastro = document.getElementById('formCadastro');
    if (formCadastro) {
        formCadastro.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(formCadastro);
            
            try {
                const response = await fetch('cadastro.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                const mensagemDiv = document.getElementById('mensagemCadastro');
                
                if (result.success) {
                    mensagemDiv.textContent = result.message;
                    mensagemDiv.className = 'mensagem sucesso';
                    mensagemDiv.style.display = 'block';
                    formCadastro.reset();
                    
                    // CAMINHO ABSOLUTO - IGUAL AO QUE FUNCIONOU NO DIAGNÓSTICO
                    setTimeout(function() {
                        window.location.href = '/pcc/Telainicial/telaInicial.php';
                    }, 3000);
                } else {
                    mensagemDiv.textContent = result.message;
                    mensagemDiv.className = 'mensagem erro';
                    mensagemDiv.style.display = 'block';
                    
                    setTimeout(function() {
                        mensagemDiv.style.display = 'none';
                    }, 3000);
                }
            } catch (error) {
                console.error('Erro:', error);
            }
        });
    }
    
    // ==================== LOGIN ====================
    const formLogin = document.getElementById('formLogin');
    if (formLogin) {
        formLogin.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(formLogin);
            
            try {
                const response = await fetch('cadastro.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                const mensagemDiv = document.getElementById('mensagemLogin');
                
                if (result.success) {
                    mensagemDiv.textContent = result.message;
                    mensagemDiv.className = 'mensagem sucesso';
                    mensagemDiv.style.display = 'block';
                    formLogin.reset();
                    
                    // CAMINHO ABSOLUTO - IGUAL AO QUE FUNCIONOU NO DIAGNÓSTICO
                    setTimeout(function() {
                        window.location.href = '/pcc/Telainicial/telaInicial.php';
                    }, 3000);
                } else {
                    mensagemDiv.textContent = result.message;
                    mensagemDiv.className = 'mensagem erro';
                    mensagemDiv.style.display = 'block';
                    
                    setTimeout(function() {
                        mensagemDiv.style.display = 'none';
                    }, 3000);
                }
            } catch (error) {
                console.error('Erro:', error);
            }
        });
    }
});