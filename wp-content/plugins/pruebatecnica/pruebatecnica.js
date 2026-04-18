(function($) {
    'use strict';

    var estado = {
        q: '',
        page: 1
    };
    var debounceTimer = null;
    var debounceMs = 150;

    function cargarUsuarios() {
        $.ajax({
            url: PruebaTecnicaAjax.ajaxUrl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: PruebaTecnicaAjax.action,
                nonce: PruebaTecnicaAjax.nonce,
                q: estado.q,
                page: estado.page,
                per_page: PruebaTecnicaAjax.perPage
            }
        }).done(function(response) {
            if (response && response.success && response.data && response.data.html) {
                $('#pruebatecnica-resultado').html(response.data.html);
            } else {
                $('#pruebatecnica-resultado').html('<p>Error cargando datos.</p>');
            }
        }).fail(function() {
            $('#pruebatecnica-resultado').html('<p>Error en la llamada AJAX.</p>');
        });
    }

    $(document).on('submit', '#pruebatecnica-search-form', function(e) {
        e.preventDefault();
    });

    $(document).on('input', '#pruebatecnica-search-form [name="q"]', function() {
        estado.q = $(this).val().trim();
        estado.page = 1;

        if (debounceTimer) {
            clearTimeout(debounceTimer);
        }

        debounceTimer = setTimeout(function() {
            cargarUsuarios();
        }, debounceMs);
    });

    $(document).on('click', '.pruebatecnica-page-link', function(e) {
        if ($(this).hasClass('pruebatecnica-page-link--disabled')) {
            e.preventDefault();
            return;
        }

        e.preventDefault();
        estado.page = parseInt($(this).data('page'), 10) || 1;
        cargarUsuarios();
    });

    $(function() {
        cargarUsuarios();
    });
})(jQuery);
