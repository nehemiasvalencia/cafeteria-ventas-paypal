document.addEventListener('DOMContentLoaded', function () {
    const messageModal = document.getElementById('messageModal');
    if (messageModal) {
        messageModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const comentario = button.getAttribute('data-comentario');

            const idInput = messageModal.querySelector('#id');
            const nombreInput = messageModal.querySelector('#nombre');
            const comentarioInput = messageModal.querySelector('#comentario');

            idInput.value = id; 
            nombreInput.value = nombre; 
            comentarioInput.value = comentario; 
        });
    }
});

/// este script no funciona si lo llamo desde aqui por eso lo incerte en la index de admin