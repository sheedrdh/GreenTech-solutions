jQuery(document).ready(function ($) {
    // Changement de statut
    $('.statut-select').on('change', function () {
        var select = $(this);
        var id = select.data('id');
        var statut = select.val();

        $.ajax({
            url: greentechAdmin.ajaxurl,
            type: 'POST',
            data: {
                action: 'greentech_update_statut',
                nonce: greentechAdmin.nonce,
                id: id,
                statut: statut
            },
            success: function (response) {
                if (response.success) {
                    // Animation de confirmation
                    select.closest('tr').css('background', '#d4edda');
                    setTimeout(function () {
                        select.closest('tr').css('background', '');
                    }, 1000);
                } else {
                    alert('Erreur : ' + response.data.message);
                }
            }
        });
    });

    // Afficher les détails
    $('.view-details').on('click', function () {
        var id = $(this).data('id');
        $('#details-' + id).toggle();
    });

    // Supprimer un devis
    $('.delete-devis').on('click', function () {
        if (!confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')) {
            return;
        }

        var button = $(this);
        var id = button.data('id');
        var row = button.closest('tr');

        $.ajax({
            url: greentechAdmin.ajaxurl,
            type: 'POST',
            data: {
                action: 'greentech_delete_devis',
                nonce: greentechAdmin.nonce,
                id: id
            },
            success: function (response) {
                if (response.success) {
                    row.fadeOut(400, function () {
                        $(this).remove();
                    });
                } else {
                    alert('Erreur : ' + response.data.message);
                }
            }
        });
    });
});
