<?php
/**
 * «Lo que conviene saber» en experiencias (1.6.20).
 *
 * Tres respuestas cortas y opcionales, que la ficha muestra solo si están contestadas:
 * - quienes_pueden:      ¿Quiénes pueden venir?
 * - punto_de_encuentro:  Punto de encuentro
 * - si_llueve:           ¿Qué pasa si llueve?
 *
 * Panel: experiencia, paso «Datos» (clevqp, clevpe, clevll; el guardado está en modulos/panel-eventos.php).
 * Ficha: bloque «Lo que conviene saber» de Single Eventos, hecho en Bricks con {acf_…} y condiciones.
 */

defined( 'ABSPATH' ) || exit;

// Campo del formulario => campo ACF (la clave ACF es field_cl_ + nombre).
function cl_saber_campos() {
	return array(
		'clevqp' => 'quienes_pueden',
		'clevpe' => 'punto_de_encuentro',
		'clevll' => 'si_llueve',
	);
}

// Largo máximo de cada respuesta.
function cl_saber_largo() {
	return 200;
}

// ¿Hay al menos una respuesta? (sugerencia de «Ver cómo queda»)
function cl_saber_hay( $id ) {
	foreach ( cl_saber_campos() as $campo ) {
		if ( '' !== trim( (string) get_post_meta( $id, $campo, true ) ) ) {
			return true;
		}
	}
	return false;
}

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$titulos = array(
		'quienes_pueden'     => '¿Quiénes pueden venir?',
		'punto_de_encuentro' => 'Punto de encuentro',
		'si_llueve'          => '¿Qué pasa si llueve?',
	);
	$campos = array();
	foreach ( $titulos as $nombre => $titulo ) {
		$campos[] = array(
			'key'          => 'field_cl_' . $nombre,
			'name'         => $nombre,
			'label'        => $titulo,
			'type'         => 'text',
			'maxlength'    => cl_saber_largo(),
			'instructions' => 'Opcional. Vacío: la ficha no lo muestra.',
		);
	}
	acf_add_local_field_group( array(
		'key'        => 'group_cl_conviene_saber',
		'title'      => 'Lo que conviene saber',
		'fields'     => $campos,
		'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'evento' ) ) ),
		'position'   => 'normal',
		'menu_order' => 49,
	) );
} );
