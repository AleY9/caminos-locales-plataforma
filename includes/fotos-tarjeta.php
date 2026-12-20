<?php
/**
 * Foto de las tarjetas (1.6.11).
 *
 * Las tarjetas recortan la foto principal desde el centro (5:4 en los listados, 4:3 en «Otros alojamientos de…»,
 * cuadrada en «Más alojamientos»). Una foto vertical pierde más de la mitad. Si la foto principal es vertical
 * (ancho menor a 0,9 veces el alto), la tarjeta usa la primera foto horizontal de la galería de la ficha;
 * si no hay, la primera casi cuadrada; si tampoco, la vertical. La ficha (hero) sigue con la foto principal:
 * el hero ya muestra las verticales enteras (includes/hero.php).
 *
 * Sin cambios en Bricks: se filtra get_post_thumbnail_id() solo mientras se arma una tarjeta
 * (bucle de consulta de Bricks o elemento «Entradas relacionadas»), nunca para la ficha que se está mirando,
 * en wp-admin ni para las fichas compactas de servicios (su «Foto o logo» puede ser un logo).
 */

defined( 'ABSPATH' ) || exit;

function cl_foto_proporcion( $att ) {
	$m = $att ? wp_get_attachment_metadata( $att ) : array();
	$w = isset( $m['width'] ) ? (int) $m['width'] : 0;
	$h = isset( $m['height'] ) ? (int) $m['height'] : 0;
	return ( $w && $h ) ? $w / $h : 0;
}

// Fotos de la galería de una ficha, en orden.
function cl_foto_galeria_de( $post_id ) {
	$tipo = get_post_type( $post_id );
	if ( 'alojamiento' === $tipo && function_exists( 'cl_aloj_galeria' ) ) {
		return cl_aloj_galeria( $post_id );
	}
	if ( 'evento' === $tipo && function_exists( 'cl_ev_galeria' ) ) {
		return cl_ev_galeria( $post_id );
	}
	if ( 'emprendimientos' === $tipo && function_exists( 'cl_fotos_leer' ) ) {
		$ids = array();
		foreach ( array( 'pres1', 'pres2', 'pres3', 'act1', 'act2', 'act3', 'act4', 'act5', 'act6' ) as $s ) {
			$v = cl_fotos_leer( $post_id, $s );
			if ( $v ) {
				$ids[] = $v;
			}
		}
		return $ids;
	}
	return array();
}

// Primera foto horizontal de la galería (o, si no hay, la primera casi cuadrada). 0 si no hay.
function cl_foto_galeria_horizontal( $post_id ) {
	$casi = 0;
	foreach ( cl_foto_galeria_de( $post_id ) as $g ) {
		$rg = cl_foto_proporcion( $g );
		if ( $rg >= 1.2 ) {
			return (int) $g;
		}
		if ( ! $casi && $rg >= 1.0 ) {
			$casi = (int) $g;
		}
	}
	return $casi;
}

// Foto para la tarjeta: la principal, salvo que sea vertical y haya otra mejor en la galería.
function cl_foto_tarjeta_id( $post_id ) {
	static $cache = array();
	$post_id = (int) $post_id;
	if ( ! isset( $cache[ $post_id ] ) ) {
		$t = (int) get_post_meta( $post_id, '_thumbnail_id', true ); // Sin get_post_thumbnail_id(): lo filtramos.
		$r = cl_foto_proporcion( $t );
		$o = ( $t && $r && $r < 0.9 ) ? cl_foto_galeria_horizontal( $post_id ) : 0;
		$cache[ $post_id ] = $o ? $o : $t;
	}
	return $cache[ $post_id ];
}

// ¿Se está armando una tarjeta? Bucles de Bricks y el elemento «Entradas relacionadas».
$GLOBALS['cl_tarjeta_relacionadas'] = 0;
add_filter( 'bricks/element/settings', function ( $settings, $element ) {
	if ( isset( $element->name ) && 'related-posts' === $element->name ) {
		$GLOBALS['cl_tarjeta_relacionadas']++;
	}
	return $settings;
}, 10, 2 );
add_filter( 'bricks/frontend/render_element', function ( $html, $element ) {
	if ( isset( $element->name ) && 'related-posts' === $element->name && $GLOBALS['cl_tarjeta_relacionadas'] > 0 ) {
		$GLOBALS['cl_tarjeta_relacionadas']--;
	}
	return $html;
}, 10, 2 );

function cl_armando_tarjeta() {
	if ( $GLOBALS['cl_tarjeta_relacionadas'] > 0 ) {
		return true;
	}
	return class_exists( '\Bricks\Query' ) && method_exists( '\Bricks\Query', 'is_any_looping' ) && \Bricks\Query::is_any_looping();
}

add_filter( 'post_thumbnail_id', function ( $thumbnail_id, $post ) {
	if ( ! $thumbnail_id || ! $post || ( is_admin() && ! wp_doing_ajax() ) ) {
		return $thumbnail_id;
	}
	if ( function_exists( 'bricks_is_builder' ) && bricks_is_builder() ) {
		return $thumbnail_id;
	}
	$post_id = is_object( $post ) ? (int) $post->ID : (int) $post;
	if ( ! in_array( get_post_type( $post_id ), array( 'alojamiento', 'evento', 'emprendimientos' ), true ) ) {
		return $thumbnail_id;
	}
	if ( $post_id === (int) get_queried_object_id() || ! cl_armando_tarjeta() ) {
		return $thumbnail_id;
	}
	if ( function_exists( 'cl_es_servicio' ) && 'emprendimientos' === get_post_type( $post_id ) && cl_es_servicio( $post_id ) ) {
		return $thumbnail_id;
	}
	$otra = cl_foto_tarjeta_id( $post_id );
	return $otra ? $otra : $thumbnail_id;
}, 10, 2 );
