// filmes-data.js
// Dados falsos para testes (comentários e usuário)

window.comentariosDB = {
    casaCera: [
        { usuario: "João Silva", texto: "Muito tenso! Adorei.", data: "10/01/2024" },
        { usuario: "Maria Oliveira", texto: "O final é surpreendente.", data: "12/01/2024" }
    ],
    halloween: [
        { usuario: "Carlos", texto: "Clássico do terror!", data: "01/02/2024" }
    ],
    crepusculo: []
};

// Simula um usuário logado (para testar comentários)
window.usuarioLogado = {
    id: 1,
    nome: "Usuário Teste",
    email: "teste@email.com"
};

// Para deslogar, use: window.usuarioLogado = null;