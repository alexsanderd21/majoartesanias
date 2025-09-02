$(document).ready(function(){
    $('#idCliente').focus();
    $('#totalVenta').val('0');

    $('input, select, button').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            let inputs = $('input, select, button');
            let idx = inputs.index(this);
            if (idx + 1 < inputs.length) {
                inputs[idx + 1].focus();
            }
        }
    });

    $('#buscar-cliente').click(function(){
        var idCliente = $('#idCliente').val();
        $.ajax({
            type: 'POST',
            url: '../controlador/VentaController.php',
            data: {buscarCliente: true, idCliente: idCliente},
            success: function(data){
                if(data.error){
                    alert(data.error);
                }else{
                    $('#nombreCliente').val(data.NombresyApellidos);
                }
            }
        });
    });

    $('#buscar-producto').click(function(){
        var codigo = $('#codigo').val();
        $.ajax({
            type: 'POST',
            url: '../controlador/VentaController.php',
            data: {buscarProducto: true, codigo: codigo},
            success: function(data){
                if(data.error){
                    alert(data.error);
                }else{
                    $('#nombreProducto').val(data.ArticuloNombre);
                }
            }
        });
    });

    $('#agregar-producto').click(function(){
        var codigo = $('#codigo').val();
        var cantidad = $('#cantidad').val();
        $.ajax({
            type: 'POST',
            url: '../controlador/VentaController.php',
            data: {agregarProducto: true, codigo: codigo, cantidad: cantidad},
            success: function(data){
                if(data.error){
                    alert(data.error);
                }else{
                    $('#tabla-productos tbody').append('<tr><td>'+codigo+'</td><td>'+$('#nombreProducto').val()+'</td><td>'+cantidad+'</td><td>'+data.precioVenta+'</td><td>'+data.total+'</td></tr>');
                    $('#totalVenta').val((parseFloat($('#totalVenta').val()) || 0) + parseFloat(data.total));
                }
            }
        });
    });

    $('#realizar-venta').click(function(e){
        e.preventDefault();
        var productos = [];
        $('#tabla-productos tbody tr').each(function(){
            var codigo = $(this).find('td:first').text();
            var cantidad = $(this).find('td:nth-child(3)').text();
            var precioVenta = $(this).find('td:nth-child(4)').text();
            productos.push({codigo: codigo, cantidad: cantidad, precioVenta: precioVenta});
        });
        var totalVenta = $('#totalVenta').val();
        $.ajax({
            type: 'POST',
            url: '../controlador/VentaController.php',
            data: {
                realizarVenta: true,
                idCliente: $('#idCliente').val(),
                totalVenta: totalVenta,
                tipoPago: $('#tipoPago').val(),
                montoPago: $('#montoPago').val(),
                productos: JSON.stringify(productos),
                nombreCliente: $('#nombreCliente').val()
            },
            success: function(data){
                alert(data.mensaje);
                $('#idCliente').val('');
                $('#nombreCliente').val('');
                $('#codigo').val('');
                $('#nombreProducto').val('');
                $('#cantidad').val('');
                $('#tabla-productos tbody').empty();
                $('#totalVenta').val('0');
                $('#montoPago').val('');
            }
        });
    });
});