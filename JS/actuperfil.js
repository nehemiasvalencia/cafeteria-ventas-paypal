document.addEventListener('DOMContentLoaded', function() {
    const editarPerfilModal = document.getElementById('editarperfil'); 
    if (editarPerfilModal) {
        editarPerfilModal.addEventListener('show.bs.modal', (event) => {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const nombre = button.getAttribute('data-nombre');
            const apellido = button.getAttribute('data-apellido');
            const correo = button.getAttribute('data-correo');
            const telefono = button.getAttribute('data-telefono');

            document.getElementById('Nombre').value = nombre;
            document.getElementById('Apellido').value = apellido;
            document.getElementById('correo').value = correo;
            document.getElementById('inputTelefono').value = telefono;
        });
    }
});