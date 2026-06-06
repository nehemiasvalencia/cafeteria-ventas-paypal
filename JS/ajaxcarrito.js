$(document).ready(function() {
    $('.add-to-cart').click(function(event) {
        event.preventDefault();

        var productId = $(this).data('product-id');
        var userId = $(this).data('user-id'); 

        $.ajax({
            url: 'Cliente',
            method: 'POST',
            data: {
                product_id: productId,
                user_id: userId 
            },
            
        });
    });
});
