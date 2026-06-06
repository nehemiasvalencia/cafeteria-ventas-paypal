const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            imagePreview.innerHTML = ""; // Limpiar previsualización previa
            reader.onload = function(event) {
                const imgElement = document.createElement('img');
                imgElement.src = event.target.result;
                imgElement.style.maxWidth = "100%";
                imgElement.style.maxHeight = "300px"; // Limitar el tamaño máximo de la imagen
                imagePreview.appendChild(imgElement);
            }
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '<span>Previsualización de imagen</span>';
        }
    });