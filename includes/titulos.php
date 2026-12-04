<?php
/**
 * Títulos sin punto final (1.3.2).
 *
 * Al guardar, se saca el punto final del nombre de emprendimientos, alojamientos y experiencias, y de la
 * localidad (desde el panel, wp-admin, MCP o cualquier otro lado). Así nadie tiene que leer una ayuda más.
 * No se toca lo que termina en «...», «…» o «etc.».
 */

defined( 'ABSPATH' ) || exit;

function cl_sin_punto_final( $texto ) {
	if ( ! is_string( $texto ) ) {
		return $texto;
	}
	$t = rtrim( $texto );
	if ( '.' !== substr( $t, -1 ) || '..' === substr( $t, -2 ) || preg_match( '/\betc\.$/iu', $t ) ) {
		return $texto;
	}
	return rtrim( substr( $t, 0, -1 ) );
}

add_filter( 'wp_insert_post_data', function ( $data ) {
	if ( in_array( $data['post_type'] ?? '', array( 'emprendimientos', 'alojamiento', 'evento' ), true ) && isset( $data['post_title'] ) ) {
		$data['post_title'] = cl_sin_punto_final( $data['post_title'] );
	}
	return $data;
} );

// Pasa por update_post_meta y por ACF (sanitize_meta).
add_filter( 'sanitize_post_meta_localidad', 'cl_sin_punto_final' );

/**
 * Direcciones (slug) sin signos raros (1.5.5).
 *
 * WordPress deja en la dirección los signos que no son ASCII («·», «–», «•», «|»…) y la URL queda con
 * %c2%b7 y parecidos. Ej.: «Entrega de llaves para Airbnb · Ana Pérez» → …/entrega-de-llaves-para-airbnb-ana-perez/.
 * Solo al guardar (contexto 'save'), antes de que WordPress arme la dirección; las letras con tilde ya
 * llegan sin tilde. Vale para todo lo que arma su dirección desde el título.
 */
add_filter( 'sanitize_title', function ( $title, $raw = '', $context = 'display' ) {
	if ( 'save' !== $context || ! is_string( $title ) ) {
		return $title;
	}
	$limpio = preg_replace( '/(?![\x00-\x7F])[\p{P}\p{S}]/u', ' ', $title );
	return null === $limpio ? $title : $limpio;
}, 9, 3 );
