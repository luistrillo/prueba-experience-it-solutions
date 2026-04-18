(function($) {
    'use strict';

    var estado = {
        q: '',
        page: 1
    };
    var debounceTimer = null;
    var debounceMs = 150;
    var skeletonRows = 5;

    function renderSkeletonTable() {
        var rows = '';
        var i;
        var j;

        for (i = 0; i < skeletonRows; i += 1) {
            rows += '<tr>';
            for (j = 0; j < 5; j += 1) {
                rows += '<td><span class="pruebatecnica-skeleton-line"></span></td>';
            }
            rows += '</tr>';
        }

        return (
            '<table class="pruebatecnica-tabla pruebatecnica-tabla--skeleton">' +
                '<thead>' +
                    '<tr>' +
                        '<th>Username</th>' +
                        '<th>Nombre</th>' +
                        '<th>Apellido1</th>' +
                        '<th>Apellido2</th>' +
                        '<th>Correo electronico</th>' +
                    '</tr>' +
                '</thead>' +
                '<tbody>' + rows + '</tbody>' +
            '</table>'
        );
    }

    function cargarUsuarios() {
        $('#pruebatecnica-resultado').addClass('pruebatecnica-loading').html(renderSkeletonTable());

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
        }).always(function() {
            $('#pruebatecnica-resultado').removeClass('pruebatecnica-loading');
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
