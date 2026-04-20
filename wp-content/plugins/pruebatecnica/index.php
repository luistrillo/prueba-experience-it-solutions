<?php
/**
 * Plugin Name: Prueba Tecnica Luis
 * Description: Listado de usuarios con filtros y paginacion AJAX, simulando llamada POST a API.
 * Version: 1.0.0
 * Author: Luis Trillo
 * Author URI: https://www.linkedin.com/in/luis-trillo-gonzalez/
 */


 require_once plugin_dir_path(__FILE__) . 'admin.php';



if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function pruebatecnica_shortcode_tabla_usuarios() {
    ob_start();
    ?>
    <div class="pruebatecnica-wrapper">
        <form id="pruebatecnica-search-form">
            <div class="pruebatecnica-search-input-wrap">
                <span class="pruebatecnica-search-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" focusable="false">
                        <path d="M10.5 3a7.5 7.5 0 1 1 0 15 7.5 7.5 0 0 1 0-15Zm0 2a5.5 5.5 0 1 0 3.47 9.77l4.13 4.13a1 1 0 1 0 1.41-1.41l-4.13-4.13A5.5 5.5 0 0 0 10.5 5Z" fill="currentColor"></path>
                    </svg>
                </span>
                <input type="text" name="q" placeholder="Escribe para buscar por nombre, apellidos o correo" autocomplete="off">
            </div>
        </form>

        <div id="pruebatecnica-resultado"></div>
    </div>
    <?php
    $html = ob_get_clean();

    $html = preg_replace( '/>\s+</', '><', $html );

    return $html;
}
add_shortcode( 'tabla_usuarios', 'pruebatecnica_shortcode_tabla_usuarios' );

function pruebatecnica_register_assets() {
    wp_enqueue_script(
        'pruebatecnica-js',
        plugins_url( 'pruebatecnica.js', __FILE__ ),
        array( 'jquery' ),
        '1.0.0',
        true
    );

    wp_localize_script(
        'pruebatecnica-js',
        'PruebaTecnicaAjax',
        array(
            'ajaxUrl'  => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'pruebatecnica_nonce' ),
            'perPage'  => 5,
            'action'   => 'pruebatecnica_get_usuarios',
        )
    );
    wp_enqueue_style(
        'mi-plugin-style',
        plugin_dir_url( __FILE__ ) . 'style.css',
        array(),
        '1.0'
    );
}
add_action( 'wp_enqueue_scripts', 'pruebatecnica_register_assets' );

function pruebatecnica_admin_enqueue_assets( $hook_suffix ) {
    if ( ! isset( $_GET['page'] ) || 'prueba-tecnica-ver-usuarios' !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) {
        return;
    }
    pruebatecnica_register_assets();
}
add_action( 'admin_enqueue_scripts', 'pruebatecnica_admin_enqueue_assets' );

function pruebatecnica_simular_api_post_usuarios() {
    $fallback = array(
            array( 'id' => 1, 'email' => 'maria.garcia@hotmail.com', 'name' => 'Maria', 'surname1' => 'Garcia', 'surname2' => 'Lopez' ),
            array( 'id' => 2, 'email' => 'juan.martinez@hotmail.com', 'name' => 'Juan', 'surname1' => 'Martinez', 'surname2' => 'Ruiz' ),
            array( 'id' => 3, 'email' => 'laura.sanchez@hotmail.com', 'name' => 'Laura', 'surname1' => 'Sanchez', 'surname2' => 'Molina' ),
            array( 'id' => 4, 'email' => 'carlos.fernandez@hotmail.com', 'name' => 'Carlos', 'surname1' => 'Fernandez', 'surname2' => 'Castro' ),
            array( 'id' => 5, 'email' => 'ana.perez@hotmail.com', 'name' => 'Ana', 'surname1' => 'Perez', 'surname2' => 'Navarro' ),
            array( 'id' => 6, 'email' => 'david.torres@gmail.com', 'name' => 'David', 'surname1' => 'Torres', 'surname2' => 'Ortega' ),
            array( 'id' => 7, 'email' => 'elena.ramirez@hotmail.com', 'name' => 'Elena', 'surname1' => 'Ramirez', 'surname2' => 'Gil' ),
            array( 'id' => 8, 'email' => 'pablo.diaz@hotmail.com', 'name' => 'Pablo', 'surname1' => 'Diaz', 'surname2' => 'Vega' ),
            array( 'id' => 9, 'email' => 'sara.romero@hotmail.com', 'name' => 'Sara', 'surname1' => 'Romero', 'surname2' => 'Serrano' ),
            array( 'id' => 10, 'email' => 'jorge.alonso@gmail.com', 'name' => 'Jorge', 'surname1' => 'Alonso', 'surname2' => 'Mendez' ),
            array( 'id' => 11, 'email' => 'lucia.herrera@hotmail.com', 'name' => 'Lucia', 'surname1' => 'Herrera', 'surname2' => 'Santos' ),
            array( 'id' => 12, 'email' => 'miguel.navarro@gmail.com', 'name' => 'Miguel', 'surname1' => 'Navarro', 'surname2' => 'Prieto' ),
            array( 'id' => 13, 'email' => 'alba.leon@hotmail.com', 'name' => 'Alba', 'surname1' => 'Leon', 'surname2' => 'Rey' ),
            array( 'id' => 14, 'email' => 'adrian.iglesias@hotmail.com', 'name' => 'Adrian', 'surname1' => 'Iglesias', 'surname2' => 'Crespo' ),
            array( 'id' => 15, 'email' => 'nuria.cano@hotmail.com', 'name' => 'Nuria', 'surname1' => 'Cano', 'surname2' => 'Campos' ),
            array( 'id' => 16, 'email' => 'daniel.morales@hotmail.com', 'name' => 'Daniel', 'surname1' => 'Morales', 'surname2' => 'Rojas' ),
            array( 'id' => 17, 'email' => 'sofia.delgado@hotmail.com', 'name' => 'Sofia', 'surname1' => 'Delgado', 'surname2' => 'Marin' ),
            array( 'id' => 18, 'email' => 'raul.ortiz@gmail.com', 'name' => 'Raul', 'surname1' => 'Ortiz', 'surname2' => 'Calvo' ),
            array( 'id' => 19, 'email' => 'paula.reyes@hotmail.com', 'name' => 'Paula', 'surname1' => 'Reyes', 'surname2' => 'Fuentes' ),
            array( 'id' => 20, 'email' => 'ivan.medina@hotmail.com', 'name' => 'Ivan', 'surname1' => 'Medina', 'surname2' => 'Acosta' ),
            array( 'id' => 21, 'email' => 'irene.garrido@gmail.com', 'name' => 'Irene', 'surname1' => 'Garrido', 'surname2' => 'Nuñez' ),
            array( 'id' => 22, 'email' => 'hugo.vazquez@hotmail.com', 'name' => 'Hugo', 'surname1' => 'Vazquez', 'surname2' => 'Blanco' ),
            array( 'id' => 23, 'email' => 'marta.suarez@hotmail.com', 'name' => 'Marta', 'surname1' => 'Suarez', 'surname2' => 'Pascual' ),
            array( 'id' => 24, 'email' => 'alex.rivas@hotmail.com', 'name' => 'Alex', 'surname1' => 'Rivas', 'surname2' => 'Cuevas' ),
            array( 'id' => 25, 'email' => 'noelia.franco@hotmail.com', 'name' => 'Noelia', 'surname1' => 'Franco', 'surname2' => 'Aguilar' ),
            array( 'id' => 26, 'email' => 'sergio.moya@hotmail.com', 'name' => 'Sergio', 'surname1' => 'Moya', 'surname2' => 'Benitez' ),
            array( 'id' => 27, 'email' => 'patricia.solis@hotmail.com', 'name' => 'Patricia', 'surname1' => 'Solis', 'surname2' => 'Roldan' ),
    );

    $api_url = defined( 'API_URL' ) ? API_URL : '';
    if ( empty( $api_url ) ) {
        return array( 'usuarios' => $fallback );
    }

    $headers = array( 'Accept' => 'application/json' );
    if ( defined( 'API_KEY' ) && API_KEY ) {
        $headers['Authorization'] = 'Bearer ' . API_KEY;
    }

    $response = wp_remote_post(
        $api_url,
        array(
            'timeout' => 5,
            'headers' => $headers,
        )
    );

    if ( is_wp_error( $response ) ) {
        return array( 'usuarios' => $fallback );
    }

    $code = wp_remote_retrieve_response_code( $response );
    if ( $code < 200 || $code >= 300 ) {
        return array( 'usuarios' => $fallback );
    }

    $body    = wp_remote_retrieve_body( $response );
    $decoded = json_decode( $body, true );

    if ( ! is_array( $decoded ) ) {
        return array( 'usuarios' => $fallback );
    }

    if ( isset( $decoded['usuarios'] ) && is_array( $decoded['usuarios'] ) ) {
        return array( 'usuarios' => $decoded['usuarios'] );
    }

    if ( array_keys( $decoded ) === range( 0, count( $decoded ) - 1 ) ) {
        return array( 'usuarios' => $decoded );
    }

    return array( 'usuarios' => $fallback );
}

function pruebatecnica_filtrar_usuarios( $usuarios, $query ) {
    $query = trim( (string) $query );

    if ( '' === $query ) {
        return array_values( $usuarios );
    }

    return array_values(
        array_filter(
            $usuarios,
            function( $usuario ) use ( $query ) {
                $apellidos = $usuario['surname1'] . ' ' . $usuario['surname2'];
                $texto     = $usuario['name'] . ' ' . $apellidos . ' ' . $usuario['email'];

                return false !== stripos( $texto, $query );
            }
        )
    );
}

function pruebatecnica_render_tabla_y_paginacion( $usuarios_paginados, $pagina_actual, $total_paginas ) {
    ob_start();
    ?>
    <table class="pruebatecnica-tabla">
        <thead>
            <tr>
                <th>Username</th>
                <th>Nombre</th>
                <th>Apellido1</th>
                <th>Apellido2</th>
                <th>Correo electronico</th>
            </tr>
        </thead>
        <tbody>
            <?php if ( empty( $usuarios_paginados ) ) : ?>
                <tr><td colspan="5">No hay resultados.</td></tr>
            <?php else : ?>
                <?php foreach ( $usuarios_paginados as $usuario ) : ?>
                    <tr>
                        <td><?php echo esc_html( $usuario['name'] ); ?></td>
                        <td><?php echo esc_html( $usuario['name'] ); ?></td>
                        <td><?php echo esc_html( $usuario['surname1'] ); ?></td>
                        <td><?php echo esc_html( $usuario['surname2'] ); ?></td>
                        <td><?php echo esc_html( $usuario['email'] ); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="pruebatecnica-paginador">
        <?php if ( $pagina_actual > 1 ) : ?>
            <a href="#" class="pruebatecnica-page-link" data-page="<?php echo esc_attr( $pagina_actual - 1 ); ?>" aria-label="Página anterior">&lt; Previous</a>
        <?php else : ?>
            <span class="pruebatecnica-page-link pruebatecnica-page-link--disabled" aria-disabled="true">&lt; Previous</span>
        <?php endif; ?>

        <?php for ( $p = 1; $p <= $total_paginas; $p++ ) : ?>
            <?php if ( $p === $pagina_actual ) : ?>
                <span class="pruebatecnica-page-link pruebatecnica-page-link--current"><?php echo esc_html( $p ); ?></span>
            <?php else : ?>
                <a href="#" class="pruebatecnica-page-link" data-page="<?php echo esc_attr( $p ); ?>"><?php echo esc_html( $p ); ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ( $pagina_actual < $total_paginas ) : ?>
            <a href="#" class="pruebatecnica-page-link" data-page="<?php echo esc_attr( $pagina_actual + 1 ); ?>">Next &gt;</a>
        <?php else : ?>
            <span class="pruebatecnica-page-link pruebatecnica-page-link--disabled" aria-disabled="true">Next &gt;</span>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

function pruebatecnica_ajax_get_usuarios() {
    check_ajax_referer( 'pruebatecnica_nonce', 'nonce' );

    $q         = isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '';
    $page      = isset( $_POST['page'] ) ? max( 1, (int) $_POST['page'] ) : 1;
    $per_page  = isset( $_POST['per_page'] ) ? max( 1, (int) $_POST['per_page'] ) : 5;

    $respuesta_api = pruebatecnica_simular_api_post_usuarios();
    $usuarios      = isset( $respuesta_api['usuarios'] ) ? $respuesta_api['usuarios'] : array();
    $filtrados     = pruebatecnica_filtrar_usuarios( $usuarios, $q );

    $total         = count( $filtrados );
    $total_paginas = max( 1, (int) ceil( $total / $per_page ) );
    $page          = min( $page, $total_paginas );
    $offset        = ( $page - 1 ) * $per_page;
    $pagina_data   = array_slice( $filtrados, $offset, $per_page );

    $html = pruebatecnica_render_tabla_y_paginacion( $pagina_data, $page, $total_paginas );

    wp_send_json_success(
        array(
            'html'         => $html,
            'paginaActual' => $page,
            'totalPaginas' => $total_paginas,
            'total'        => $total,
        )
    );
}
add_action( 'wp_ajax_pruebatecnica_get_usuarios', 'pruebatecnica_ajax_get_usuarios' );
add_action( 'wp_ajax_nopriv_pruebatecnica_get_usuarios', 'pruebatecnica_ajax_get_usuarios' );
