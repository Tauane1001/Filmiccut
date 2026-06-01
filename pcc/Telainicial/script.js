document.addEventListener('DOMContentLoaded', function () {

    const carrossel = document.querySelector('.lista-filmes');

    if (!carrossel) return;

    let isDown = false;
    let startX;
    let scrollLeft;

    carrossel.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX - carrossel.offsetLeft;
        scrollLeft = carrossel.scrollLeft;
        carrossel.style.cursor = 'grabbing';
    });

    carrossel.addEventListener('mouseleave', () => {
        isDown = false;
        carrossel.style.cursor = 'grab';
    });

    carrossel.addEventListener('mouseup', () => {
        isDown = false;
        carrossel.style.cursor = 'grab';
    });

    carrossel.addEventListener('mousemove', (e) => {
        if (!isDown) return;

        e.preventDefault();

        const x = e.pageX - carrossel.offsetLeft;
        const walk = (x - startX) * 1.5;

        carrossel.scrollLeft = scrollLeft - walk;
    });

    // clique no filme
    carrossel.addEventListener('click', (e) => {

        if (isDown) return;

        const filme = e.target.closest('.filme');

        if (filme) {
            const link = filme.dataset.link;

            if (link) {
                window.location.href = link;
            }
        }
    });

});