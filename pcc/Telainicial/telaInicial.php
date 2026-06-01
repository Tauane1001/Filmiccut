<?php
session_start();


// Lê o arquivo JSON com os filmes
$json = file_get_contents('../data/filmes.json');
$data = json_decode($json, true);
$filmesPrincipais = $data['principais'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Header estilo IMDb</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

<style>
   
body {
    margin: 0;
    font-family: "Bebas Neue", sans-serif;
    background: #0A0614;
    color: #F2F2FF;
      overflow-x: hidden;
}

/* HEADER */
.header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #120A26;
    padding: 10px 20px;
}

/* ESQUERDA */
.left {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* LOGO NEON */
.logo {
      font-family: "Bebas Neue", sans-serif;
    color: #B026FF;
    font-weight: bold;
    font-size: 20px;
    letter-spacing: 2px;

    text-shadow:
        0 0 5px #B026FF,
        0 0 10px #B026FF,
        0 0 20px #B026FF,
        0 0 40px #B026FF;

    animation: flicker 2s infinite;
}

/* ANIMAÇÃO NEON */
@keyframes flicker {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.85; }
    52% { opacity: 0.4; }
    55% { opacity: 1; }
    57% { opacity: 0.6; }
    60% { opacity: 1; }
}

/* BUSCA */
.search-container {
    display: flex;
    align-items: center;
    flex: 1;
    max-width: 600px;
    margin: 0 20px;
    background: #F2F2FF;
    border-radius: 4px;
    position: relative;
}

/* BOTÃO ALL */
.dropdown-btn {
    background: #F2F2FF;
    border: none;
    padding: 8px 10px;
    cursor: pointer;
}

/* MENU DROPDOWN */
.dropdown-menu {
    position: absolute;
    top: 45px;
    left: 0;
    width: 260px;
    background: #120A26;
    border-radius: 6px;
    display: none;
    flex-direction: column;
    padding: 10px 0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.6);
    z-index: 10;
}

.dropdown-item {
    padding: 12px 20px;
    color: #A9A3C2;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.dropdown-item:hover {
    background: #1B1235;
    color: #F2F2FF;
}

.active {
    color: #B026FF;
}

.divider {
    height: 1px;
    background: #1B1235;
    margin: 8px 0;
}

.search-container input {
    flex: 1;
    border: none;
    padding: 8px;
    outline: none;
}

.search-btn {
    background: #F2F2FF;
    border: none;
    padding: 8px 12px;
    cursor: pointer;
}

/* DIREITA */
.right {
    display: flex;
    gap: 15px;
    color: #F2F2FF;
}

.right span:hover {
    text-decoration: underline;
}



.watchlist-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #120A26;
    padding: 6px 12px;
    border-radius: 20px;
    cursor: pointer;
    transition: 0.3s;
}

.watchlist-btn:hover {
    background: #1B1235;
}

.watchlist-btn .icon {
    background: #1B1235;
    padding: 6px;
    border-radius: 50%;
}
.watchlist-effect {
    position: relative;
    color: #F2F2FF; 
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 14px;
    border-radius: 20px;
    text-decoration: none;
    background: #120A26;
    height: 30px; /* 👈 FIX PRINCIPAL */
    overflow: hidden;
}

.watchlist-effect:hover {
    background: #1B1235;
}

/* TEXTO BASE */
.watchlist-effect span:first-child {
    color: #F2F2FF;
    font-size: 14px;
    font-weight: bold;
    z-index: 1;
}

/* TEXTO DO EFEITO */
.watchlist-effect span:last-child {
    position: absolute;
    left: 0;
    width: 100%;
    text-align: center;

    color: transparent;
    opacity: 0;

    background: linear-gradient(
        108deg,
        transparent 0 55%,
        rgba(242,242,255,0.9) 55% 60%,
        transparent 60% 70%
    ) 0 0 / 200% 100%, #B026FF;

    -webkit-background-clip: text;
}

/* MOSTRA NO HOVER */
.watchlist-effect:hover span:last-child {
    opacity: 1;
}
.watchlist-effect svg path {
    fill: #F2F2FF; /* texto principal */
}

/* SPARKLES */
.watchlist-effect svg {
    position: absolute;
    width: 10px;
    opacity: 0;
}

.watchlist-effect svg:nth-of-type(1) { left: 0; top: 20%; }
.watchlist-effect svg:nth-of-type(2) { left: 20%; top: 80%; }
.watchlist-effect svg:nth-of-type(3) { left: 50%; top: 40%; }
.watchlist-effect svg:nth-of-type(4) { left: 75%; top: 60%; }
.watchlist-effect svg:nth-of-type(5) { left: 100%; top: 30%; }

.watchlist-effect:hover svg {
    opacity: 1;
    animation: sparkle 0.6s forwards;
}

@keyframes sparkle {
    0% { transform: scale(0); }
    50% { transform: scale(1.3); }
    100% { transform: scale(0); }
}

.lang-container {
    position: relative;
    cursor: pointer;
}

.lang-menu {
    position: absolute;
    right: 0;
    top: 35px;
    width: 260px;
    background: #1f1f1f;
    border-radius: 8px;
    display: none;
    flex-direction: column;
    padding: 10px 0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.6);
    z-index: 999;
}

.lang-title {
    padding: 10px 20px;
    font-size: 12px;
    color: #A9A3C2;
    font-weight: bold;
}

.lang-item {
    padding: 12px 20px;
    color: #A9A3C2;
    cursor: pointer;
}

.lang-item:hover {
    background: #1B1235;
    color: #F2F2FF;
}

.lang-item.active {
    color: #B026FF;
}
.carousel {
    position: relative;
    width: 95%;
    height: 520px;
    margin: 20px auto;
    overflow: hidden;
    border-radius: 12px;
    background: #1B1235;
}

/* slides */
.slides {
    display: flex;
    height: 100%;
    transition: transform 0.6s ease;
}

.slide {
    min-width: 100%;
    height: 100%;
    position: relative;
}

/* imagem */
.slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.55);
}

/* overlay escuro */
.slide::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(0,0,0,0.85) 0%,
        rgba(0,0,0,0.4) 40%,
        rgba(0,0,0,0.1) 100%
    );
}

/* conteúdo em cima */
.slide-content {
    position: absolute;
    bottom: 40px;
    left: 40px;
    z-index: 2;
    display: flex;
    align-items: flex-end;
    gap: 20px;
}

/* poster pequeno */
.poster {
     position: relative;
    display: inline-block; /* garante que o botão fique preso na imagem */
    width: 110px;
    height: 160px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 0 20px rgba(0,0,0,0.8);
}

.poster img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: none;
}

/* texto */
.movie-info h2 {
    color: #F2F2FF;
    margin: 0;
    font-size: 34px;
      font-family: "Bebas Neue", sans-serif;
}

.movie-info p {
    color: #A9A3C2;
    margin-top: 6px;
    font-size: 16px;
}

/* botão play */
.play-btn {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    border: 3px solid #B026FF;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #B026FF;
    font-size: 24px;
    cursor: pointer;
    transition: 0.3s;
}

.play-btn:hover {
    background: #B026FF;
    color: #0A0614;
}

/* setas */
.arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 52px;
    height: 70px;
    background: rgba(10,6,20,0.5);
    border: 1px solid rgba(242,242,255,0.3);
    color: #F2F2FF;
    font-size: 28px;
    cursor: pointer;
    z-index: 5;
    transition: 0.3s;
}

.arrow:hover {
    background: rgba(242,242,255,0.15);
}

.arrow-left {
    left: 15px;
}

.arrow-right {
    right: 15px;
}
/* =========================
   CARROSSEL
========================= */
.carrossel-filmes {
    margin-top: 20px;
    width: 100%;
    position: relative;
}

/* =========================
   LISTA DE FILMES - MOSTRA 6 POR VEZ
========================= */
.lista-filmes {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    gap: 20px;
    overflow-x: auto;
    overflow-y: hidden;
    scroll-behavior: smooth;
    cursor: grab;
    padding-bottom: 10px;
    
    /* CALCULA PARA MOSTRAR EXATAMENTE 6 FILMES */
    scroll-snap-type: x mandatory;
    
    /* Esconde a scrollbar */
    scrollbar-width: none;
    -ms-overflow-style: none;
}

.lista-filmes::-webkit-scrollbar {
    display: none;
}

.lista-filmes:active {
    cursor: grabbing;
}

/* =========================
   CARD DO FILME - LARGURA PARA CABER 6 NA TELA
========================= */
.filme {
    flex: 0 0 calc((100% - (20px * 5)) / 6); /* 6 filmes, 5 espaços de 20px */
    min-width: calc((100% - (20px * 5)) / 6);
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
    cursor: pointer;
    user-select: none;
    -webkit-user-select: none;
    scroll-snap-align: start;
}

.filme:hover {
    transform: scale(1.03);
}

/* =========================
   IMAGEM DO FILME
========================= */
.filme img {
    width: 100%;
    aspect-ratio: 2 / 3;
    object-fit: cover;
    border-radius: 8px;
    
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
    pointer-events: none;
}

/* =========================
   INFORMAÇÕES DO FILME
========================= */
.info-filme {
    margin-top: 10px;
    display: flex;
    flex-direction: column;
    gap: 4px;
    pointer-events: none;
    
}

.titulo-filme {
    font-weight: bold;
    font-size: 16px;
    color: #F2F2FF;
    margin-bottom: 0;
    white-space: normal;
    word-break: break-word;
    font-family: "Bebas Neue", sans-serif;
}

.casa {
    display: flex;
    gap: 10px;
    align-items: center;
}

.ano {
    color: #A9A3C2;
    font-size: 14px;
}

.nota {
    color: #ffcc00;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* =========================
   RESPONSIVIDADE - AJUSTA QUANTIDADE DE FILMES POR TAMANHO DE TELA
========================= */
@media (max-width: 1200px) {
    .filme {
        flex: 0 0 calc((100% - (20px * 4)) / 5); /* 5 filmes */
        min-width: calc((100% - (20px * 4)) / 5);
    }
}

@media (max-width: 992px) {
    .filme {
        flex: 0 0 calc((100% - (20px * 3)) / 4); /* 4 filmes */
        min-width: calc((100% - (20px * 3)) / 4);
    }
}

@media (max-width: 768px) {
    body {
        padding-left: 20px;
        padding-right: 20px;
    }
    
    .filme {
        flex: 0 0 calc((100% - (20px * 2)) / 3); /* 3 filmes */
        min-width: calc((100% - (20px * 2)) / 3);
    }
    
    .titulo-filme {
        font-size: 13px;
    }
    
    .ano, .nota {
        font-size: 12px;
    }
}

@media (max-width: 480px) {
    .filme {
        flex: 0 0 calc((100% - (20px * 1)) / 2); /* 2 filmes */
        min-width: calc((100% - (20px * 1)) / 2);
    }
}
.titulo {
    color: #F2F2FF;
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 20px;
     font-family: "Bebas Neue", sans-serif;
}
/* SEÇÃO MEUS CRIADORES */
#meus-criadores-section {
    width: 95%;
    margin: 30px auto;
}
.lista-criadores {
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
}
.criador-card {
    background: #1B1235;
    color: #F2F2FF;
    padding: 12px;
    border-radius: 10px;
    display: flex;
    gap: 12px;
    align-items: center;
    min-width: 220px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.6);
}
.criador-avatar {
    width: 72px;
    height: 72px;
    border-radius: 10px;
    object-fit: cover;
}
.seguir-btn{
    background: #B026FF;
    color: #0A0614;
    border: none;
    padding: 8px 10px;
    border-radius: 8px;
    cursor: pointer;
}
.seguir-btn.seguindo{
    background: #120A26;
    color: #F2F2FF;
    border: 1px solid #444;
}
/* BOTÃO CADASTRO */
 #btnCadastro {
  --glow-color: #B026FF;
 --glow-spread-color: rgba(143,0,255,0.48);
 --enhanced-glow-color: #8F00FF;
 --btn-color: #120A26;
 border: .25em solid var(--glow-color);
 padding: 0.55em 1.8em;
 color: var(--glow-color);
 font-size: 15px;
 font-weight: bold;
 background-color: var(--btn-color);
 border-radius: 1em;
 outline: none;
 box-shadow: 0 0 1em .25em var(--glow-color),
        0 0 4em 1em var(--glow-spread-color),
        inset 0 0 .75em .25em var(--glow-color);
 text-shadow: 0 0 .5em var(--glow-color);
 position: relative;
 transition: all 0.3s;
}
#btnCadastro::after {
 pointer-events: none;
 content: "";
 position: absolute;
 top: 120%;
 left: 0;
 height: 100%;
 width: 100%;
 background-color: var(--glow-spread-color);
 filter: blur(2em);
 opacity: .7;
 transform: perspective(1.5em) rotateX(35deg) scale(1, .6);
}

#btnCadastro:hover {
    color: var(--btn-color);
 background-color: var(--glow-color);
 box-shadow: 0 0 1em .25em var(--glow-color),
        0 0 4em 2em var(--glow-spread-color),
        inset 0 0 .75em .25em var(--glow-color);
}
#btnCadastro:active {
 box-shadow: 0 0 0.6em .25em var(--glow-color),
        0 0 2.5em 2em var(--glow-spread-color),
        inset 0 0 .5em .25em var(--glow-color);
}
/* BOTÃO RETÂNGULO AMARELO NO CANTO SUPERIOR DIREITO */
.btn-adicionar-lista {
    position: absolute;
    right: 2px;
    background: #B026FF;
    border: none;
    top: 1px;
    width: 26px;
    height: 26px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
    z-index: 10;
}

.btn-adicionar-lista:hover {
    background: #B026FF;
    transform: scale(1.05);
}

    .btn-adicionar-lista span {
    color: #0A0614;
    font-size: 20px;
    font-weight: bold;
}
.overlay-filme {
    pointer-events: none;
}
.btn-adicionar-lista.adicionado {
    background: #8F00FF;
}

.btn-adicionar-lista.adicionado span {
    color: #F2F2FF;
}
.search-box {
    position: relative;
    width: 100%;
}

.search-box input {
    width: 100%;
    padding: 8px;
    border: none;
    outline: none;
    position: relative;
    z-index: 2;
    background: transparent;
}

.search-placeholder {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #A9A3C2;
    pointer-events: none;
    transition: 0.2s;
}
.tooltip-login {
    position: absolute;
    top: 55px;
    right: 80px;

    background: #F2F2FF;
    color: #0A0614;
    padding: 10px 14px;
    border-radius: 6px;
    font-size: 14px;

    box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    z-index: 9999;

    opacity: 0;
    transform: translateY(-10px);
    transition: 0.3s ease;
}

/* seta estilo IMDb */
.tooltip-login .arrow {
    position: absolute;
    top: -6px;
    right: 20px;
    width: 12px;
    height: 12px;
    background: #F2F2FF;
    transform: rotate(45deg);
}

/* quando ativo */
.tooltip-login.show {
    opacity: 1;
    transform: translateY(0);
}
.msg-limpo {
    position: fixed;
    bottom: 80px;
    right: 20px;

    background: #8F00FF;
    color: #F2F2FF;
    padding: 10px 15px;
    border-radius: 8px;

    opacity: 0;
    transform: translateY(10px);
    transition: 0.3s;

    pointer-events: none;
    z-index: 9999;
}
.linha-divisoria {
    width: 100%;
    height: 1px;
    background: linear-gradient(to right, transparent, #00E5FF, transparent);
    margin: 20px 0 10px 0;
}
/* =========================
   CONTINUAR ASSISTINDO
========================= */

.continuar-container {
    width: 95%;
    margin: 35px auto;
}

.continuar-lista {
    display: flex;
    gap: 18px;
    overflow-x: auto;

    scrollbar-width: none;
    -ms-overflow-style: none;
}

.continuar-lista::-webkit-scrollbar {
    display: none;
}

.continuar-item {
    min-width: 320px;
    height: 180px;
    position: relative;

    border-radius: 12px;
    overflow: hidden;

    cursor: pointer;
    transition: transform 0.3s ease;
}

.continuar-item:hover {
    transform: scale(1.03);
}

.continuar-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.75);
}

/* overlay escuro */
.continuar-overlay {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;

    padding: 14px;

    background: linear-gradient(
        to top,
        rgba(0,0,0,0.95),
        rgba(0,0,0,0.2),
        transparent
    );
}

.barra-progresso {
    width: 100%;
    height: 4px;

    background: rgba(255,255,255,0.2);

    border-radius: 10px;
    overflow: hidden;

    margin-bottom: 8px;
}

.progresso {
    height: 100%;
    background: #FF4DDE;
    border-radius: 10px;
}

    continuar-overlay span {
    color: #F2F2FF;
    font-size: 14px;
}
/* FOTO PERFIL */

.perfil-netflix {
    width: 40px !important;
    height: 40px !important;

    min-width: 40px;

    border-radius: 6px;

    overflow: hidden;

    display: flex;
    align-items: center;
    justify-content: center;

    cursor: pointer;
}

.perfil-netflix img {
    width: 100% !important;
    height: 100% !important;

    object-fit: cover;

    display: block;
}
/* MENU PERFIL */

.perfil-container {
    position: relative;
}

.perfil-menu {
    position: absolute;

    top: 50px;
    right: 0;

    width: 220px;

    background: #141414;

    border: 1px solid #1B1235;

    border-radius: 10px;

    display: none;
    flex-direction: column;

    overflow: hidden;

    z-index: 9999;

    box-shadow: 0 0 20px rgba(0,0,0,0.6);
}

.perfil-menu a,
.perfil-info {
    padding: 14px 16px;

    color: #F2F2FF;

    text-decoration: none;

    font-size: 14px;

    border-bottom: 1px solid #222;
}

.perfil-menu a:hover {
    background: #222;
}
/* =========================
   TOP 10
========================= */

.top10-container{
    width:95%;
    margin:50px auto;
}

.top10-grid{
    display:flex;
    gap:30px;
    flex-wrap:wrap;
}

/* CARD */

.card{
    width:320px;
    height:420px;

    perspective:1000px;

    position:relative;
}


.card-inner{
    width:100%;
    height:100%;

    position:relative;

    transform-style:preserve-3d;

    transition:transform 1s;
}

.card:hover .card-inner{
    transform:rotateY(180deg);
}

/* FRENTE E VERSO */

.card-front,
.card-back{
    position:absolute;

    width:100%;
    height:100%;

    border-radius:16px;

    overflow:hidden;

    backface-visibility:hidden;

    box-shadow:
    0 10px 25px rgba(0,0,0,.5);
}

/* FRENTE */

.card-front{
    background:#1B1235;
}

.card-front img{
 width:100%;
    height:100%;

    object-fit:cover;
}

/* BACK SIDE */


.card-back{
    background:#120A26;

    color:#F2F2FF;

    transform:rotateY(180deg);

    padding:22px;

    box-sizing:border-box;

    display:flex;
    flex-direction:column;

    justify-content:flex-start;

    gap:14px;
}

/* TAG */

.top-tag{
    background:#00E5FF;

    color:#F2F2FF;

    width:fit-content;

    padding:6px 14px;

    border-radius:0 0 10px 10px;

    font-weight:bold;

    font-size:18px;
}

/* TITULO */

.card-back h2{
    margin:0;

    font-size:38px;

    font-weight:bold;
     font-family: "Bebas Neue", sans-serif;
}

/* INFO */

.info-top{
    display:flex;

    gap:18px;

    color:#A9A3C2;

    font-size:15px;
}

/* AVALIAÇÃO */

.avaliacao{
    display:flex;

    gap:18px;

    align-items:center;

    font-size:16px;
}

.nota{
    color:#B026FF;
}

.avaliar{
    color:#00E5FF;

    cursor:pointer;
}

/* ASSISTIDO */

.assistido{
    color:#4e8cff;

    font-size:16px;

    cursor:pointer;
}

/* DESCRIÇÃO */

.descricao{
    color:#F2F2FF;

    line-height:1.5;

    font-size:16px;

    margin-top:10px;
}

/* RESPONSIVO */

@media(max-width:768px){

    .top10-grid{
        justify-content:center;
    }

    .card{
        width:100%;
        max-width:320px;
    }
}
/* INTRO FULL SCREEN */
#intro {
    position: fixed;
    inset: 0;
    background: #0A0614;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    transition: opacity 0.8s ease;
}

/* IMAGEM DA INTRO */
.intro-img {
    width: 180px;
    margin-bottom: 30px;
    animation: zoomIn 1.5s ease;
}

/* ANIMAÇÃO DA IMAGEM */
@keyframes zoomIn {
    from {
        transform: scale(0.6);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}
/* From Uiverse.io by andrew-manzyk */ 
.loader {
  --main-size: 4em;
    --text-color: #F2F2FF;
    --shine-color: #F2F2FF40;
    --shadow-color: #A9A3C2;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  user-select: none;
  position: relative;
  font-size: var(--main-size);
  font-weight: 900;
  text-transform: uppercase;
  color: var(--text-color);
  width: 7.3em;
  height: 1em;
  filter: drop-shadow(0 0 0.05em var(--shine-color));
}

.loader .text {
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  white-space: nowrap;
  overflow: hidden;
  position: absolute;
}

.loader .text:nth-child(1) {
  clip-path: polygon(0% 0%, 11.11% 0%, 11.11% 100%, 0% 100%);
  font-size: calc(var(--main-size) / 20);
  margin-left: -2.1em;
  opacity: 0.6;
}

.loader .text:nth-child(2) {
  clip-path: polygon(11.11% 0%, 22.22% 0%, 22.22% 100%, 11.11% 100%);
  font-size: calc(var(--main-size) / 16);
  margin-left: -0.98em;
  opacity: 0.7;
}

.loader .text:nth-child(3) {
  clip-path: polygon(22.22% 0%, 33.33% 0%, 33.33% 100%, 22.22% 100%);
  font-size: calc(var(--main-size) / 13);
  margin-left: -0.33em;
  opacity: 0.8;
}

.loader .text:nth-child(4) {
  clip-path: polygon(33.33% 0%, 44.44% 0%, 44.44% 100%, 33.33% 100%);
  font-size: calc(var(--main-size) / 11);
  margin-left: -0.05em;
  opacity: 0.9;
}

.loader .text:nth-child(5) {
  clip-path: polygon(44.44% 0%, 55.55% 0%, 55.55% 100%, 44.44% 100%);
  font-size: calc(var(--main-size) / 10);
  margin-left: 0em;
  opacity: 1;
}

.loader .text:nth-child(6) {
  clip-path: polygon(55.55% 0%, 66.66% 0%, 66.66% 100%, 55.55% 100%);
  font-size: calc(var(--main-size) / 11);
  margin-left: 0.05em;
  opacity: 0.9;
}

.loader .text:nth-child(7) {
  clip-path: polygon(66.66% 0%, 77.77% 0%, 77.77% 100%, 66.66% 100%);
  font-size: calc(var(--main-size) / 13);
  margin-left: 0.33em;
  opacity: 0.8;
}

.loader .text:nth-child(8) {
  clip-path: polygon(77.77% 0%, 88.88% 0%, 88.88% 100%, 77.77% 100%);
  font-size: calc(var(--main-size) / 16);
  margin-left: 0.98em;
  opacity: 0.7;
}

.loader .text:nth-child(9) {
  clip-path: polygon(88.88% 0%, 100% 0%, 100% 100%, 88.88% 100%);
  font-size: calc(var(--main-size) / 20);
  margin-left: 2.1em;
  opacity: 0.6;
}

.loader .text span {
  animation:
    scrolling 2s cubic-bezier(0.1, 0.6, 0.9, 0.4) infinite,
    shadow 2s cubic-bezier(0.1, 0.6, 0.9, 0.4) infinite;
}

.loader .text:nth-child(1) span {
  background: linear-gradient(
    to right,
    var(--text-color) 4%,
    var(--shadow-color) 7%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .text:nth-child(2) span {
  background: linear-gradient(
    to right,
    var(--text-color) 9%,
    var(--shadow-color) 13%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .text:nth-child(3) span {
  background: linear-gradient(
    to right,
    var(--text-color) 15%,
    var(--shadow-color) 18%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .text:nth-child(4) span {
  background: linear-gradient(
    to right,
    var(--text-color) 20%,
    var(--shadow-color) 23%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .text:nth-child(6) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 29%,
    var(--text-color) 32%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .text:nth-child(7) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 34%,
    var(--text-color) 37%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .text:nth-child(8) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 39%,
    var(--text-color) 42%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .text:nth-child(9) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 45%,
    var(--text-color) 48%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.loader .line {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  height: 0.05em;
  width: calc(var(--main-size) / 2);
  margin-top: 0.9em;
  border-radius: 0.05em;
}

.loader .line::before {
  content: "";
  position: absolute;
  height: 100%;
  width: 100%;
  background-color: var(--text-color);
  opacity: 0.3;
}

.loader .line::after {
  content: "";
  position: absolute;
  height: 100%;
  width: 100%;
  background-color: var(--text-color);
  border-radius: 0.05em;
  transform: translateX(-90%);
  animation: wobble 2s cubic-bezier(0.5, 0.8, 0.5, 0.2) infinite;
}

@keyframes wobble {
  0% {
    transform: translateX(-90%);
  }
  50% {
    transform: translateX(90%);
  }
  100% {
    transform: translateX(-90%);
  }
}

@keyframes scrolling {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}

@keyframes shadow {
  0% {
    background-position: -98% 0;
  }
  100% {
    background-position: 102% 0;
  }
}
body.loading {
    overflow: hidden;
}
/* From Uiverse.io by PriyanshuGupta28 */ 
.rating {
  display:none;
}

.rating input {
  display: none;
}

.rating label {
  float: right;
  cursor: pointer;
    color: #A9A3C2;
  transition: color 0.3s;
}

.rating label:before {
  content: '\2605';
  font-size: 30px;
}

.rating input:checked ~ label,
.rating label:hover,
.rating label:hover ~ label {
  color: #6f00ff;
  transition: color 0.3s;
}
.rating-container {
    display: none;
    margin-top: 10px;
}
.avaliar-container {
    position: relative;
}

.rating {
    display: none; /* começa escondido */
}
</style>
</head>

<body>
    <!-- INTRO LOADING -->
<div id="intro">

    <img src="intro.jpg" class="intro-img">

    <!-- Loader -->
    <div class="loader">
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="text"><span>FilmiCCut</span></div>
      <div class="line"></div>
    </div>

</div>
 

<div class="header">

    <div class="left">
        <div class="logo">FilmiCCut</div>
    </div>

    <div class="search-container">

        <button class="dropdown-btn" onclick="toggleMenu()">All ▼</button>

        <div class="dropdown-menu" id="menu">
            <div class="dropdown-item active">🔍 All</div>
            <div class="dropdown-item">🎬 Titles</div>
            <div class="dropdown-item">📺 TV episodes</div>
            <div class="dropdown-item">👤 Celebs</div>
            <div class="dropdown-item">🏢 Companies</div>
            <div class="dropdown-item">🔑 Keywords</div>

            <div class="divider"></div>
            <div class="dropdown-item">🔎 Advanced search ›</div>
        </div>

        <form action="/pcc/pesquisa/pesquisa.php" method="GET">
    <div class="search-box">
    <input id="barraPesquisa" type="text" name="busca" placeholder="">
    <span class="search-placeholder">🔍 search...</span>
</div>
</form>
    </div>

    <div class="right">
      <a href="watchlist.html" class="watchlist-effect">

    <!-- sparkles -->
    <svg viewBox="0 0 96 96"><path d="M93.781 51.578C95 50.969 96 49.359 96 48c0-1.375-1-2.969-2.219-3.578 0 0-22.868-1.514-31.781-10.422-8.915-8.91-10.438-31.781-10.438-31.781C50.969 1 49.375 0 48 0s-2.969 1-3.594 2.219c0 0-1.5 22.87-10.406 31.781-8.908 8.913-31.781 10.422-31.781 10.422C1 45.031 0 46.625 0 48c0 1.359 1 2.969 2.219 3.578 0 0 22.873 1.51 31.781 10.422 8.906 8.911 10.406 31.781 10.406 31.781C45.031 95 46.625 96 48 96s2.969-1 3.562-2.219c0 0 1.523-22.871 10.438-31.781 8.913-8.908 31.781-10.422 31.781-10.422Z"/></svg>
    <svg viewBox="0 0 96 96"><path d="M93.781 51.578C95 50.969 96 49.359 96 48c0-1.375-1-2.969-2.219-3.578 0 0-22.868-1.514-31.781-10.422-8.915-8.91-10.438-31.781-10.438-31.781C50.969 1 49.375 0 48 0s-2.969 1-3.594 2.219c0 0-1.5 22.87-10.406 31.781-8.908 8.913-31.781 10.422-31.781 10.422C1 45.031 0 46.625 0 48c0 1.359 1 2.969 2.219 3.578 0 0 22.873 1.51 31.781 10.422 8.906 8.911 10.406 31.781 10.406 31.781C45.031 95 46.625 96 48 96s2.969-1 3.562-2.219c0 0 1.523-22.871 10.438-31.781 8.913-8.908 31.781-10.422 31.781-10.422Z"/></svg>
    <svg viewBox="0 0 96 96"><path d="M93.781 51.578C95 50.969 96 49.359 96 48c0-1.375-1-2.969-2.219-3.578 0 0-22.868-1.514-31.781-10.422-8.915-8.91-10.438-31.781-10.438-31.781C50.969 1 49.375 0 48 0s-2.969 1-3.594 2.219c0 0-1.5 22.87-10.406 31.781-8.908 8.913-31.781 10.422-31.781 10.422C1 45.031 0 46.625 0 48c0 1.359 1 2.969 2.219 3.578 0 0 22.873 1.51 31.781 10.422 8.906 8.911 10.406 31.781 10.406 31.781C45.031 95 46.625 96 48 96s2.969-1 3.562-2.219c0 0 1.523-22.871 10.438-31.781 8.913-8.908 31.781-10.422 31.781-10.422Z"/></svg>
    <svg viewBox="0 0 96 96"><path d="M93.781 51.578C95 50.969 96 49.359 96 48c0-1.375-1-2.969-2.219-3.578 0 0-22.868-1.514-31.781-10.422-8.915-8.91-10.438-31.781-10.438-31.781C50.969 1 49.375 0 48 0s-2.969 1-3.594 2.219c0 0-1.5 22.87-10.406 31.781-8.908 8.913-31.781 10.422-31.781 10.422C1 45.031 0 46.625 0 48c0 1.359 1 2.969 2.219 3.578 0 0 22.873 1.51 31.781 10.422 8.906 8.911 10.406 31.781 10.406 31.781C45.031 95 46.625 96 48 96s2.969-1 3.562-2.219c0 0 1.523-22.871 10.438-31.781 8.913-8.908 31.781-10.422 31.781-10.422Z"/></svg>
    <svg viewBox="0 0 96 96"><path d="M93.781 51.578C95 50.969 96 49.359 96 48c0-1.375-1-2.969-2.219-3.578 0 0-22.868-1.514-31.781-10.422-8.915-8.91-10.438-31.781-10.438-31.781C50.969 1 49.375 0 48 0s-2.969 1-3.594 2.219c0 0-1.5 22.87-10.406 31.781-8.908 8.913-31.781 10.422-31.781 10.422C1 45.031 0 46.625 0 48c0 1.359 1 2.969 2.219 3.578 0 0 22.873 1.51 31.781 10.422 8.906 8.911 10.406 31.781 10.406 31.781C45.031 95 46.625 96 48 96s2.969-1 3.562-2.219c0 0 1.523-22.871 10.438-31.781 8.913-8.908 31.781-10.422 31.781-10.422Z"/></svg>

    <span>➕Minha Lista</span>
    <span>➕Minha Lista</span>
    </a>
    <!-- Link no menu superior que leva à página 'Meus Criadores favoritos' -->
    <a href="meus-criadores.php" class="watchlist-effect" style="margin-left:8px;">
        <span>👥 Meus Criadores</span>
        <span>👥 Meus Criadores</span>
    </a>
       <!-- Botão dinâmico: Cadastro ou Sair -->
    <?php if(isset($_SESSION['usuario_id'])): ?>

<div class="perfil-container">

    <div class="perfil-netflix" onclick="togglePerfilMenu()">
        <img src="<?= $_SESSION['usuario_foto'] ?>" alt="Perfil">
    </div>

    <div class="perfil-menu" id="perfilMenu">

        <div class="perfil-info">
            👤 <?= $_SESSION['usuario_nome'] ?>
        </div>

        <a href="watchlist.html">⭐ Minha Lista</a>

        <a href="http://localhost/pcc/cadastro/logout.php">🚪 Sair</a>

    </div>

</div>

<?php else: ?>

<button 
    type="button"
    id="btnCadastro"
    onclick="window.location.href='/pcc/cadastro/cadastro.php'">
    Cadastro
</button>

<?php endif; ?>
    <div id="tooltip-login" class="tooltip-login">
    Faça login ou crie uma conta
    <div class="arrow"></div>
</div>
       <div class="lang-container">
    <span onclick="toggleLangMenu()">EN ▾</span>

    <div class="lang-menu" id="langMenu">

        <div class="lang-title">FULLY SUPPORTED</div>

        <div class="lang-item active">English (United States)</div>

        <div class="lang-title">PARTIALLY SUPPORTED</div>

        <div class="lang-item">Français (Canada)</div>
        <div class="lang-item">Français (France)</div>
        <div class="lang-item">Deutsch (Deutschland)</div>
        <div class="lang-item">Italiano (Italia)</div>
        <div class="lang-item">Português (Brasil)</div>
        <div class="lang-item">Español (España)</div>
    </div>
</div>
    </div>

</div>

<div class="carousel">

    <div class="slides" id="slides">

        <!-- slide 1 -->
        <div class="slide">

            <img src="img1.jpg">

            <div class="slide-content">
            
                <div class="poster">

                    <img src="primeiro.jpg">
                   <button class="btn-adicionar-lista" 
        data-id="slide1" 
        data-titulo="Oddity">
    <span>+</span>
</button>
                </div>

                <div class="movie-info">

                    <div class="play-btn">▶</div>

                    <h2>Oddity</h2>
                    <p>Watch the trailer</p>

                </div>

            </div>

        </div>

        <!-- slide 2 -->
        <div class="slide">

            <img src="img2.jpg">

            <div class="slide-content">

                <div class="poster">
                    <img src="segundo.jpg">
                    <button class="btn-adicionar-lista" 
        data-id="slide2" 
        data-titulo="Cult of Chucky">
    <span>+</span>
</button>
                </div>

                <div class="movie-info">

                    <div class="play-btn">▶</div>

                    <h2>Cult of Chucky</h2>
                    <p>Watch the trailer</p>

                </div>

            </div>

        </div>

        <!-- slide 3 -->
        <div class="slide">

            <img src="img3.jpg">

            <div class="slide-content">

                <div class="poster">
                    <img src="terceiro.jpg">
                   <button class="btn-adicionar-lista" 
        data-id="slide3" 
        data-titulo="Shadow">
    <span>+</span>
</button>
                </div>

                <div class="movie-info">

                    <div class="play-btn">▶</div>

                    <h2>Shadow</h2>
                    <p>Watch the trailer</p>

                </div>

            </div>

        </div>

    </div>

    <!-- A seção 'Meus Criadores' é gerada dinamicamente por `Telainicial/criadores.js` -->

    <button class="arrow arrow-left" onclick="prevSlide()">❮</button>
    <button class="arrow arrow-right" onclick="nextSlide()">❯</button>


</div>
<!-- CONTINUAR ASSISTINDO -->
<div class="continuar-container">

    <div class="linha-divisoria"></div>

    <div class="titulo">CONTINUAR ASSISTINDO</div>

    <div class="continuar-lista">

        <div class="continuar-item">
            <img src="primeiro.jpg">

            <div class="continuar-overlay">
                <div class="barra-progresso">
                    <div class="progresso" style="width: 68%;"></div>
                </div>

                <span>68% assistido</span>
            </div>
        </div>

        <div class="continuar-item">
            <img src="segundo.jpg">

            <div class="continuar-overlay">
                <div class="barra-progresso">
                    <div class="progresso" style="width: 42%;"></div>
                </div>

                <span>42% assistido</span>
            </div>
        </div>

        <div class="continuar-item">
            <img src="img3.jpg">

            <div class="continuar-overlay">
                <div class="barra-progresso">
                    <div class="progresso" style="width: 85%;"></div>
                </div>

                <span>85% assistido</span>
            </div>
        </div>

        <div class="continuar-item">
            <img src="img1.jpg">

            <div class="continuar-overlay">
                <div class="barra-progresso">
                    <div class="progresso" style="width: 30%;"></div>
                </div>

                <span>30% assistido</span>
            </div>
        </div>

    </div>

</div>

<!-- ========== CARROSSEL PRINCIPAL ========== -->
<div class="conteudo-principal">
    <div class="carrossel-filmes">
        <div class="linha-divisoria"></div>
        <div class="titulo">POPULARES NO AI CALICA</div>
        <div class="lista-filmes" id="carrossel1">

            <?php foreach ($filmesPrincipais as $filme): ?>

                <div class="filme"data-link="<?= htmlspecialchars($filme['link']) ?>">

    <div style="position:relative;">
        <img src="<?= htmlspecialchars($filme['imagem']) ?>" alt="<?= htmlspecialchars($filme['titulo']) ?>">

        <button class="btn-adicionar-lista"
           data-id="<?= md5($filme['titulo']) ?>"
            data-titulo="<?= htmlspecialchars($filme['titulo']) ?>">
            <span>+</span>
        </button>
    </div>
                   

                    <div class="info-filme">

                        <span class="titulo-filme">
                            <?= htmlspecialchars($filme['titulo']) ?>
                        </span>

                        <div class="casa">
                            <span class="ano"><?= $filme['ano'] ?></span>
                            <span class="nota">⭐ <?= number_format($filme['nota'], 1) ?></span>
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</div>
<!-- TOP 10 -->
<div class="top10-container">

    <div class="linha-divisoria"></div>

    <div class="titulo">
        TOP 10 NO AI CALICA ESSA SEMANA
    </div>

    <div class="top10-grid">

        <!-- CARD 1 -->
        <div class="card">

            

            <div class="card-inner">

                <div class="card-front">
                    <img src="primeiro.jpg">
                </div>

                <div class="card-back">

    <div class="top-tag">
        #1
    </div>

    <h2>Oddity</h2>

    <div class="info-top">

        <span>2026</span>
        <span>2h 7m</span>
        <span>12</span>

    </div>

    <div class="avaliacao">

        <span class="nota">
            ⭐ 7,7 (61 mil)
        </span>

       
        <!-- From Uiverse.io by PriyanshuGupta28 --> 
       <div class="avaliar-container">

    <span class="btn-avaliar">☆ Avaliar</span>

    <div class="rating">
      <input value="5" name="rating1" id="star5-1" type="radio">
      <label for="star5-1"></label>

      <input value="4" name="rating1" id="star4-1" type="radio">
      <label for="star4-1"></label>

      <input value="3" name="rating1" id="star3-1" type="radio">
      <label for="star3-1"></label>

      <input value="2" name="rating1" id="star2-1" type="radio">
      <label for="star2-1"></label>

      <input value="1" name="rating1" id="star1-1" type="radio">
      <label for="star1-1"></label>
    </div>

</div>
</div>

    <div class="assistido">
        👁️ Marcar como assistido
    </div>

    <p class="descricao">

        The early life of the famous musician Michael Jackson,
        known as the King of Pop.

    </p>

</div>
            </div>

        </div>

        <!-- CARD 2 -->
        <div class="card">

            

            <div class="card-inner">

                <div class="card-front">
                    <img src="segundo.jpg">
                </div>

               <div class="card-back">

    <div class="top-tag">
        #2
    </div>

    <h2>o culto de chucky</h2>

    <div class="info-top">

        <span>2026</span>
        <span>2h 7m</span>
        <span>12</span>

    </div>

    <div class="avaliacao">

        <span class="nota">
            ⭐ 7,7 (61 mil)
        </span>

        <div class="avaliar-container">

    <span class="btn-avaliar">☆ Avaliar</span>

    <div class="rating">
      <input value="5" name="rating2" id="star5-2" type="radio">
      <label for="star5-2"></label>

      <input value="4" name="rating2" id="star4-2" type="radio">
      <label for="star4-2"></label>

      <input value="3" name="rating2" id="star3-2" type="radio">
      <label for="star3-2"></label>

      <input value="2" name="rating2" id="star2-2" type="radio">
      <label for="star2-2"></label>

      <input value="1" name="rating2" id="star1-2" type="radio">
      <label for="star1-2"></label>
    </div>

</div>

    </div>

    <div class="assistido">
        👁️ Marcar como assistido
    </div>

    <p class="descricao">

        The early life of the famous musician Michael Jackson,
        known as the King of Pop.

    </p>

</div>

            </div>

        </div>

        <!-- CARD 3 -->
        <div class="card">

           

            <div class="card-inner">

                <div class="card-front">
                    <img src="terceiro.jpg">
                </div>

                <div class="card-back">

    <div class="top-tag">
        #3
    </div>

    <h2>Michael</h2>

    <div class="info-top">

        <span>2026</span>
        <span>2h 7m</span>
        <span>12</span>

    </div>

    <div class="avaliacao">

        <span class="nota">
            ⭐ 7,7 (61 mil)
        </span>

        <div class="avaliar-container">

    <span class="btn-avaliar">☆ Avaliar</span>

    <div class="rating">
      <input value="5" name="rating3" id="star5-3" type="radio">
      <label for="star5-3"></label>

      <input value="4" name="rating3" id="star4-3" type="radio">
      <label for="star4-3"></label>

      <input value="3" name="rating3" id="star3-3" type="radio">
      <label for="star3-3"></label>

      <input value="2" name="rating3" id="star2-3" type="radio">
      <label for="star2-3"></label>

      <input value="1" name="rating3" id="star1-3" type="radio">
      <label for="star1-3"></label>
    </div>

</div>

    </div>

    <div class="assistido">
        👁️ Marcar como assistido
    </div>

    <p class="descricao">

        The early life of the famous musician Michael Jackson,
        known as the King of Pop.

    </p>

</div>

            </div>

        </div>

    </div>

</div>
<script>
    // ================= MENU =================
function toggleMenu() {
    const menu = document.getElementById("menu");
    menu.style.display = menu.style.display === "flex" ? "none" : "flex";
}

function toggleLangMenu() {
    const menu = document.getElementById("langMenu");
    menu.style.display = menu.style.display === "flex" ? "none" : "flex";
}

document.addEventListener("click", function(e) {
    const menu = document.getElementById("menu");
    const btn = document.querySelector(".dropdown-btn");

    const langMenu = document.getElementById("langMenu");
    const langBtn = document.querySelector(".lang-container span");

    if (menu && btn && !btn.contains(e.target) && !menu.contains(e.target)) {
        menu.style.display = "none";
    }

    if (langMenu && langBtn && !langBtn.contains(e.target) && !langMenu.contains(e.target)) {
        langMenu.style.display = "none";
    }
});


// ================= CARROSSEL =================
let index = 0;

const slides = document.getElementById("slides");
const totalSlides = document.querySelectorAll(".slide").length;

if (slides) {
    setInterval(nextSlide, 4000);
}

function nextSlide() {
    index++;
    if (index >= totalSlides) index = 0;
    updateSlide();
}

function prevSlide() {
    index--;
    if (index < 0) index = totalSlides - 1;
    updateSlide();
}

function updateSlide() {
    slides.style.transform = `translateX(-${index * 100}%)`;
}


// ================= LOGIN =================
const btnCadastro = document.getElementById('btnCadastro');

if (btnCadastro) {
    btnCadastro.addEventListener('click', () => {

        const textoBotao = btnCadastro.textContent.trim();

        if (textoBotao === 'Cadastro') {
            window.location.href = 'http://localhost/pcc/cadastro/cadastro.php';
        } else {
            const confirmar = confirm('Deseja realmente sair?');
            if (confirmar) {
                window.location.href = 'http://localhost/pcc/cadastro/logout.php';
            }
        }
    });
}


// ================= TUDO QUE PRECISA DO DOM =================
document.addEventListener("DOMContentLoaded", () => {

    const msg = document.getElementById("msg-limpo");

    const input = document.getElementById("barraPesquisa");
    const placeholder = document.querySelector(".search-placeholder");


    // ================= WATCHLIST (RESTAURAR) =================
    let watchlist = JSON.parse(localStorage.getItem("watchlist")) || [];

    document.querySelectorAll(".btn-adicionar-lista").forEach(botao => {

        const id = botao.dataset.id;
        const span = botao.querySelector("span");

        const existe = watchlist.some(item => item.id === id);

        if (existe) {
            span.textContent = "✓";
            botao.classList.add("adicionado");
        }
    });


    // ================= ADICIONAR / REMOVER =================
    document.addEventListener("click", (e) => {

        const botao = e.target.closest(".btn-adicionar-lista");
        if (!botao) return;

        const span = botao.querySelector("span");

        const id = botao.dataset.id;
        const titulo = botao.dataset.titulo;
        const img = botao.parentElement.querySelector("img")?.src;

        let watchlist = JSON.parse(localStorage.getItem("watchlist")) || [];

        const index = watchlist.findIndex(item => item.id === id);

        if (index === -1) {
            watchlist.push({ id, titulo, img });
            span.textContent = "✓";
            botao.classList.add("adicionado");
        } else {
            watchlist.splice(index, 1);
            span.textContent = "+";
            botao.classList.remove("adicionado");
        }

        localStorage.setItem("watchlist", JSON.stringify(watchlist));
    });


    // ================= BOTÃO LIMPAR =================
    const btnLimpar = document.createElement("button");

    btnLimpar.textContent = "Limpar minha lista";
    btnLimpar.style.position = "fixed";
    btnLimpar.style.bottom = "20px";
    btnLimpar.style.right = "20px";
    btnLimpar.style.padding = "10px 15px";
    btnLimpar.style.background = "#9319b1ff";
    btnLimpar.style.color = "#F2F2FF";
    btnLimpar.style.border = "none";
    btnLimpar.style.borderRadius = "8px";
    btnLimpar.style.cursor = "pointer";
    btnLimpar.style.zIndex = "9999";

    document.body.appendChild(btnLimpar);


    btnLimpar.addEventListener("click", () => {

        const confirmar = confirm("Deseja limpar toda a lista?");
        if (!confirmar) return;

        localStorage.removeItem("watchlist");

        document.querySelectorAll(".btn-adicionar-lista span").forEach(span => {
            span.textContent = "+";
        });

        document.querySelectorAll(".btn-adicionar-lista").forEach(btn => {
            btn.classList.remove("adicionado");
        });

        // 🔥 mensagem funcionando corretamente
        if (msg) {
            msg.style.opacity = "1";
            msg.style.transform = "translateY(0)";

            setTimeout(() => {
                msg.style.opacity = "0";
                msg.style.transform = "translateY(10px)";
            }, 2500);
        }
    });


    // ================= SEARCH =================
    if (input && placeholder) {

        input.addEventListener("input", () => {
            placeholder.style.opacity = input.value.length > 0 ? "0" : "1";
        });

        placeholder.addEventListener("click", () => {
            input.focus();
        });
    }
});


// ================= TOOLTIP LOGIN =================
window.addEventListener("load", () => {

    const tooltip = document.getElementById("tooltip-login");
    const btn = document.getElementById("btnCadastro");

    if (btn && btn.textContent.trim() === "Cadastro") {

        setTimeout(() => {
            tooltip?.classList.add("show");
        }, 800);

        setTimeout(() => {
            tooltip?.classList.remove("show");
        }, 5000);
    }
});
function togglePerfilMenu() {

    const menu = document.getElementById("perfilMenu");

    if(menu.style.display === "flex") {
        menu.style.display = "none";
    } else {
        menu.style.display = "flex";
    }
}

document.addEventListener("click", function(e){

    const container = document.querySelector(".perfil-container");

    if(container && !container.contains(e.target)) {

        const menu = document.getElementById("perfilMenu");

        if(menu){
            menu.style.display = "none";
        }
    }
});
// INTRO LOADING
window.addEventListener("load", () => {

    document.body.classList.add("loading");

    setTimeout(() => {
        const intro = document.getElementById("intro");

        intro.style.opacity = "0";

        setTimeout(() => {
            intro.style.display = "none";
            document.body.classList.remove("loading");
        }, 800);

    }, 2500); // tempo da intro (2.5s)
});

document.querySelectorAll(".btn-avaliar").forEach(btn => {

    btn.addEventListener("click", () => {

        const container = btn.parentElement;
        const rating = container.querySelector(".rating");

        // 🔥 troca um pelo outro
        btn.style.display = "none";
        rating.style.display = "inline-block";
    });

});
// quando escolher uma estrela
document.querySelectorAll(".rating input").forEach(input => {

    input.addEventListener("change", () => {

        const rating = input.closest(".rating");
        const container = input.closest(".avaliar-container");
        const btn = container.querySelector(".btn-avaliar");

        const valor = input.value;

        // esconde estrelas
        rating.style.display = "none";

        // volta botão com a nota
        btn.style.display = "inline-block";
        btn.textContent = `⭐ ${valor}`;
    });

});
</script>

<!-- mensagem -->
<div id="msg-limpo" class="msg-limpo">
    Lista apagada com sucesso!
</div>

<?php include '../rodape/rodape.php'; ?>
<!-- script principal da página (carrossel, watchlist, etc.) -->
<script src="script.js"></script>
<!-- script que implementa seguir/desseguir criadores e renderiza a seção 'Meus Criadores' -->
<script src="criadores.js"></script>
</body>
</html>