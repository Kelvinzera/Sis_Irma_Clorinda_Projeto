document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggler = document.querySelector('.sidebar-toggler');
    const body = document.body; // Ou o elemento que você usa para as classes de estado

    if (sidebarToggler) {
        sidebarToggler.addEventListener('click', function() {
            body.classList.toggle('sidebar-open'); // Alterna a classe para expandir/recolher
            // Se você estiver usando sidebar-collapse:
            // body.classList.toggle('sidebar-collapse');
        });
    }

    // Opcional: Fechar a sidebar clicando fora dela (para efeito overlay)
    const wrapper = document.querySelector('.wrapper'); // Ou o elemento que conterá o "overlay"
    if (wrapper) {
        wrapper.addEventListener('click', function(event) {
            // Verifica se o clique foi no overlay (o ::after pseudo-elemento ou uma div de overlay)
            // e se a sidebar está aberta
            if (body.classList.contains('sidebar-open') && !event.target.closest('.main-sidebar')) {
                body.classList.remove('sidebar-open');
            }
        });
    }
}); 