jQuery(document).ready(function ($) {
    $('#greentech-devis-form').on('submit', function (e) {
        e.preventDefault();

        var form = $(this);
        var submitBtn = form.find('.greentech-submit-btn');
        var messagesDiv = $('.greentech-devis-messages');

        // Désactiver le bouton
        submitBtn.prop('disabled', true).text('Envoi en cours...');
        messagesDiv.removeClass('success error').hide();

        $.ajax({
            url: greentechAjax.ajaxurl,
            type: 'POST',
            data: form.serialize(),
            success: function (response) {
                if (response.success) {
                    messagesDiv
                        .addClass('success')
                        .html(response.data.message)
                        .fadeIn();
                    form[0].reset();
                } else {
                    messagesDiv
                        .addClass('error')
                        .html(response.data.message)
                        .fadeIn();
                }
            },
            error: function () {
                messagesDiv
                    .addClass('error')
                    .html('Une erreur est survenue. Veuillez réessayer.')
                    .fadeIn();
            },
            complete: function () {
                submitBtn.prop('disabled', false).text('Envoyer ma demande');

                // Scroll vers le message
                $('html, body').animate({
                    scrollTop: messagesDiv.offset().top - 100
                }, 500);
            }
        });
    });
});
