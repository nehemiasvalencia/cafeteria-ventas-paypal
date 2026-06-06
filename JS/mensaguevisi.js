$(document).ready(function() {
   

    $('.add-to-cart').on('click', function() {
        var productId = $(this).data('product-id');
 
        $.ajax({
            url: 'Normal', 
            type: 'POST',
            data: { product_id: productId },
            success: function(response) {
                if (response === 'success') {
                    alert("Para agregar productos al carrito debe haberse registrado o iniciado session");
                } else {
                    alert("Para agregar productos al carrito debe haberse registrado o iniciado session");
                }
            }
        });
    });
 });