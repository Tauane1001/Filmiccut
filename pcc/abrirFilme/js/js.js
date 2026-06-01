

function mostrarDescricao() {
    document.getElementById("descricaoBox").className = "conteudoAtivo";
    document.getElementById("comentariosBox").className = "conteudoOculto";
    document.getElementById("trailerBox").className = "conteudoOculto";
    let itens = document.querySelectorAll(".itensSelecao");
    itens[0].classList.add("ativo");
    itens[1].classList.remove("ativo");
    itens[2].classList.remove("ativo");
}

function mostrarComentarios() {
    document.getElementById("descricaoBox").className = "conteudoOculto";
    document.getElementById("comentariosBox").className = "conteudoAtivo";
    document.getElementById("trailerBox").className = "conteudoOculto";
    let itens = document.querySelectorAll(".itensSelecao");
    itens[1].classList.add("ativo");
    itens[0].classList.remove("ativo");
    itens[2].classList.remove("ativo");
}

function mostrarTrailer() {
    document.getElementById("descricaoBox").className = "conteudoOculto";
    document.getElementById("comentariosBox").className = "conteudoOculto";
    document.getElementById("trailerBox").className = "conteudoAtivo";

    let itens = document.querySelectorAll(".itensSelecao");
    itens[0].classList.remove("ativo");
    itens[1].classList.remove("ativo");
    itens[2].classList.add("ativo");
}

function adicionarComentario() {
    let input = document.getElementById("inputComentario");
    let texto = input.value;

    if (texto.trim() === "") {
        alert("Digite um comentário!");
        return;
    }

    let lista = document.getElementById("listaComentarios");

    let novoComentario = document.createElement("div");
    novoComentario.classList.add("comentario");
    novoComentario.innerText = texto;

    lista.appendChild(novoComentario);

    input.value = "";
}


const fundo = document.getElementById("imagemFundo");

fundo.style.backgroundImage = `url(${fundo.dataset.bg})`;
fundo.style.backgroundPosition = fundo.dataset.pos || "center top";



document.querySelectorAll(".miniaturas img").forEach(img => {
    img.addEventListener("click", () => {
        document.getElementById("imagemAtual").src = img.src;

        document.querySelectorAll(".miniaturas img")
            .forEach(i => i.classList.remove("ativa"));

        img.classList.add("ativa");
    });
});

function abrirTrailer(nome) {
    window.location.href = `../../Assistir/player.html?trailer=${nome}`;
}
function abrirFilme(nome) {
    window.location.href = `../../Assistir/player.html?filme=${nome}`;
}