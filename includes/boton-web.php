<?php
/**
 * Texto del botón del sitio web (1.6.19).
 *
 * Hay emprendimientos que no enlazan su propia web sino una nota, un video o un catálogo. En el panel (Contacto,
 * debajo de «Sitio web», campo clwtex) eligen qué dice el botón, de una lista corta.
 * - Se guarda en texto_sitio_web. Vacío = el texto de siempre.
 * - Fichas (Bricks): {echo:cl_web_texto} en el botón de emprendimientos y en el de alojamientos (dentro del bucle
 *   del emprendimiento); {echo:cl_web_texto('Sitio web')} en las fichas de servicios, que usan una etiqueta corta.
 * Sumar una opción: una línea en cl_web_textos() y la misma en el campo clwtex del formulario de Contacto.
 */

defined( 'ABSPATH' ) || exit;

// La primera es la de siempre.
function cl_web_textos() {
	return array( 'Visitá nuestro sitio Web', 'Mirá la nota', 'Mirá el video', 'Mirá el catálogo' );
}

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_cl_boton_web',
		'title'    => 'Botón del sitio web',
		'fields'   => array(
			array(
				'key'           => 'field_cl_texto_sitio_web',
				'name'          => 'texto_sitio_web',
				'label'         => '¿Qué dice el botón del sitio web?',
				'type'          => 'select',
				'choices'       => array_combine( cl_web_textos(), cl_web_textos() ),
				'default_value' => cl_web_textos()[0],
				'instructions'  => 'Para cuando el enlace no es una web propia sino una nota, un video o un catálogo.',
			),
		),
		'location' => array(
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'emprendimientos' ) ),
		),
		'position'   => 'normal',
		'menu_order' => 50,
	) );
} );

add_filter( 'bricks/code/echo_function_names', function ( $names ) {
	return array_merge( (array) $names, array( 'cl_web_texto' ) );
} );

// {echo:cl_web_texto} → lo que eligió el emprendimiento, o el texto de siempre ($corto, si se indica).
function cl_web_texto( $corto = '' ) {
	$textos = cl_web_textos();
	$t      = (string) get_post_meta( get_the_ID(), 'texto_sitio_web', true );
	if ( in_array( $t, $textos, true ) && $t !== $textos[0] ) {
		return $t;
	}
	return '' !== (string) $corto ? (string) $corto : $textos[0];
}
