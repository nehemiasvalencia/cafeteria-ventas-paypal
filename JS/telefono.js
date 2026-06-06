const inputTelefono = document.getElementById('inputTelefono');

        inputTelefono.addEventListener('input', function (e) {
            let telefono = e.target.value.replace(/\D/g, ''); 
            if (telefono.length > 4) {
                telefono = telefono.slice(0, 4) + '-' + telefono.slice(4);
            }
            e.target.value = telefono.slice(0, 9);
        });