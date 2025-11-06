$(function() {
    $('#form_contacto').submit(function(e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: '../../controller/ctr_mail.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if(response.status === "success"){
                    Swal.fire({
                        icon: 'success',
                        title: '¡Mensaje enviado!',
                        text: response.message
                    });
                    $('#form_contacto')[0].reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo enviar el mensaje. Por favor, intente nuevamente.'
                });
            }
        });
    });
});
