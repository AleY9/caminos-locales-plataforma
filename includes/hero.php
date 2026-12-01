<?php
/**
 * Hero de las fichas (1.4.8).
 *
 * El hero de las tres fichas (emprendimiento, alojamiento y experiencia) es Bricks: clase cl-hero en la sección y CSS
 * en el bloque «cl-hero» del CSS general de Bricks (Ajustes → Código personalizado). En escritorio la foto se ve en
 * 16:9 con el texto abajo a la izquierda; en el celular, la foto en 4:3 y el texto debajo.
 *
 * {echo:cl_hero_vertical} da '1' si la foto principal es vertical o casi cuadrada (ancho menor a 1,2 veces el alto).
 * En Bricks va como atributo data-vertical de la sección: con '1', en escritorio el fondo es la misma foto difuminada
 * y la foto entera va a la derecha (como el afiche de las experiencias). En el panel se pide una foto horizontal.
 */

defined( 'ABSPATH' ) || exit;

function cl_hero_vertical( $post_id = 0 ) {
	$post_id = absint( $post_id ) ? absint( $post_id ) : get_the_ID();
	$foto    = $post_id ? get_post_thumbnail_id( $post_id ) : 0;
	if ( ! $foto ) {
		return '';
	}
	$m = wp_get_attachment_metadata( $foto );
	$w = isset( $m['width'] ) ? (int) $m['width'] : 0;
	$h = isset( $m['height'] ) ? (int) $m['height'] : 0;
	if ( ! $w || ! $h ) {
		return '';
	}
	return $w < 1.2 * $h ? '1' : '';
}

add_filter( 'bricks/code/echo_function_names', function ( $names ) {
	return array_merge( (array) $names, array( 'cl_hero_vertical' ) );
} );
