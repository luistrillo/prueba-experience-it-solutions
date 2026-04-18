<?php

add_action('admin_menu', 'add_admin_menu_luis');

function add_admin_menu_luis(){

    add_menu_page(
        'Prueba técnica Luis Trillo',
        'Luis Trillo Prueba técnica', 
        'manage_options',
        'prueba-tecnica-explicacion',
        'funcion_explicacion',
        'dashicons-admin-generic',
        1
    );

    add_submenu_page(
        'prueba-tecnica-explicacion',
        'Explicación de mi solución',
        'Explicación',
        'manage_options',
        'prueba-tecnica-explicacion',
        'funcion_explicacion'
    );

    add_submenu_page(
        'prueba-tecnica-explicacion',
        'Ver Usuarios',
        'Ver usuarios',
        'manage_options',
        'prueba-tecnica-ver-usuarios',
        'funcion_ver_usuarios'
    );
}


function funcion_explicacion(){
    echo '
    <style>
        .listado li {
            list-style: auto;
        }
        .wrap{
            margin: 20px auto;
            width: 90%;
        }
        .listado{
            width: 95%;
            margin: auto;
        }
    </style>
    <div class="wrap"> 
        <h1>Mi enfoque para esta solución</h1>
        <p>Después de pensar en cómo estructurar esto, decidí ir con un plugin porque me gusta mantener las funcionalidades separadas del theme. Así, se puede reutilizar fácilmente en cualquier sitio de WordPress sin depender del diseño o funcionalidades concretas de cada theme/sitio</p>
        <p>Usé un shortcode para el listado de usuarios, ya que es práctico para insertarlo donde sea necesario. La búsqueda y paginación van con AJAX para evitar recargas como se pedía en la prueba técnica.</p>
        <p>Como el endpoint de la API no estaba disponible, simulé la llamada POST a luistrillo.com. En un proyecto real, esto se conectaría a una API externa para obtener datos en JSON, pero en este caso como esa web no esta disponible siempre lanzará un error, capturo el error y manejo dicho error en la llamada API para siempre devolver los datos en formato JSON.</p>
        <p> El sistema de filtrado permite búsquedas parciales y no distingue entre mayúsculas y minúsculas sobre los campos de nombre, apellidos y correo electrónico, facilitando una experiencia más flexible y tolerante para el usuario. </p> 
        <p> Se ha unificado el filtrado en un único campo de búsqueda para simplificar la interfaz y reducir la carga cognitiva, evitando múltiples inputs innecesarios. </p> 
        <p> Además, se ha eliminado el botón de búsqueda en pro de una búsqueda en tiempo real con un debounce de 300 ms. Esta decisión mejora la experiencia de usuario al reducir la fricción, eliminando la necesidad de interacción adicional y proporcionando resultados de forma progresiva a medida que el usuario escribe. </p> 
        <p> El uso de debounce permite agrupar las pulsaciones del usuario y evitar un exceso de peticiones al backend, logrando un equilibrio entre inmediatez en la respuesta y eficiencia en el consumo de recursos. </p>
        <p>Técnicamente, usé las funciones estándar de WordPress para encolar scripts y estilos, y localicé los datos AJAX desde PHP. La respuesta se maneja con wp_ajax para que funcione tanto para usuarios logueados como no. Todo esto mantiene la seguridad con nonces y sanitización.</p>
        <p>Como mejora de experiencia de usuario, se ha añadido un skeleton loader en la tabla de usuarios. Este permite mostrar un estado de carga visual mientras se obtienen los datos desde la API, evitando que la interfaz quede en blanco y proporcionando feedback inmediato al usuario. </p> 
        <p> De esta forma, se mejora la percepción de rendimiento y se comunica claramente que el sistema está procesando la solicitud, reduciendo la incertidumbre durante las llamadas AJAX.</p>
    </div>';

    echo '
    
        <div class="wrap">
            <h3>Para usar el shortcode, solo se debe poner en cualquier página: <code>[tabla_usuarios]</code></h3>
            <p>Lo agregué en el admin y en la home para mostrar su versatilidad, aunque en producción no expondría datos sensibles así. Es solo para la prueba técnica.</p>
            <p><a href="/wp-admin/admin.php?page=prueba-tecnica-ver-usuarios">Ver en el admin</a></p>
            <p><a href="/">Ver en la Home</a></p>
        </div>
    
    ';
}

function funcion_ver_usuarios() {
    echo '<div class="wrap">';
    echo '<h1>' . esc_html__( 'Ver usuarios') . '</h1>';
    echo do_shortcode( '[tabla_usuarios]' );
    echo '</div>';
}