function validarSoloLetras(input) {
    //para que fucnione poner esto en el control (input) oninput="validarSoloLetras(this)"
    var regex = /[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g;
    input.value = input.value.replace(regex, '');  
}