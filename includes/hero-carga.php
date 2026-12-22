<?php
/**
 * Carga rápida de la foto del hero (1.6.16).
 *
 * Bricks carga los fondos en diferido: la sección sale del servidor con la clase bricks-lazy-hidden (sin foto) y la foto
 * recién se pide cuando corre su JS. En el hero eso se notaba en la primera visita: en compu, letras blancas sobre
 * blanco; en el celular, el recuadro verde vacío.
 *
 * Acá, solo para la sección cl-hero de las tres fichas:
 * - se saca la carga diferida (el resto de la página sigue igual);
 * - la foto se precarga desde el <head>, con prioridad alta;
 * - se usa la medida más chica que alcanza para la pantalla (la original, solo en pantallas grandes o de alta densidad);
 * - mientras llega, en compu el fondo es el verde del sitio (en el celular ya lo era).
 *
 * Sin cambios en Bricks. El resto del CSS del hero está en el bloque «cl-hero» del CSS general (ver includes/hero.php).
 */

defined( 'ABSPATH' ) || exit;

// El hero no se carga en diferido.
add_filter( 'bricks/element/set_root_attributes', function ( $attributes, $element = null ) {
	if ( empty( $attributes['class'] ) || ! is_array( $attributes['class'] ) ) {
		return $attributes;
	}
	$clases = explode( ' ', implode( ' ', array_filter( $attributes['class'], 'is_string' ) ) );
	if ( in_array( 'cl-hero', $clases, true ) ) {
		$attributes['class'] = array_values( array_diff( $attributes['class'], array( 'bricks-lazy-hidden' ) ) );
	}
	return $attributes;
}, 10, 2 );

// ¿La plantilla que se está usando tiene la sección cl-hero? (La ficha compacta de servicios no la tiene.)
function cl_hero_en_plantilla() {
	if ( ! class_exists( '\Bricks\Database' ) ) {
		return false;
	}
	$id = isset( \Bricks\Database::$active_templates['content'] ) ? (int) \Bricks\Database::$active_templates['content'] : 0;
	foreach ( $id ? (array) \Bricks\Database::get_data( $id, 'content' ) : array() as $e ) {
		$c = isset( $e['settings']['_cssClasses'] ) ? $e['settings']['_cssClasses'] : '';
		if ( is_string( $c ) && in_array( 'cl-hero', explode( ' ', $c ), true ) ) {
			return true;
		}
	}
	return false;
}

// URL de la medida más chica (sin recortar) que tenga al menos $ancho px; si no hay, la original.
function cl_hero_foto_url( $foto, $ancho ) {
	$url  = wp_get_attachment_url( $foto );
	$m    = wp_get_attachment_metadata( $foto );
	$w    = isset( $m['width'] ) ? (int) $m['width'] : 0;
	$h    = isset( $m['height'] ) ? (int) $m['height'] : 0;
	$best = 0;
	if ( ! $w || ! $h || empty( $m['sizes'] ) || ! is_array( $m['sizes'] ) ) {
		return $url;
	}
	foreach ( $m['sizes'] as $nombre => $s ) {
		$sw = isset( $s['width'] ) ? (int) $s['width'] : 0;
		$sh = isset( $s['height'] ) ? (int) $s['height'] : 0;
		if ( ! $sh || $sw < $ancho || $sw >= $w || ( $best && $sw >= $best ) || abs( $sw / $sh - $w / $h ) > 0.03 ) {
			continue;
		}
		$src = wp_get_attachment_image_src( $foto, $nombre );
		if ( ! empty( $src[0] ) ) {
			$best = $sw;
			$url  = $src[0];
		}
	}
	return $url;
}

add_action( 'wp_head', function () {
	if ( ! is_singular( array( 'emprendimientos', 'alojamiento', 'evento' ) ) || ! cl_hero_en_plantilla() ) {
		return;
	}
	$css  = '@media (min-width:768px){.cl-hero{background-color:#1f4645}}';
	$foto = (int) get_post_thumbnail_id( get_queried_object_id() );
	$full = $foto ? wp_get_attachment_url( $foto ) : '';
	if ( $full ) {
		$medidas = array(
			array( '(max-width:767px)', cl_hero_foto_url( $foto, 1000 ) ),
			array( '(min-width:768px) and (max-width:1600px) and (max-resolution:1.49dppx)', cl_hero_foto_url( $foto, 1500 ) ),
			array( '(min-width:1601px), (min-width:768px) and (min-resolution:1.5dppx)', $full ),
		);
		if ( 1 === count( array_unique( array_column( $medidas, 1 ) ) ) ) {
			$medidas = array( array( '', $full ) );
		}
		foreach ( $medidas as $md ) {
			list( $media, $url ) = $md;
			echo '<link rel="preload" as="image" fetchpriority="high" href="' . esc_url( $url ) . '"' . ( $media ? ' media="' . esc_attr( $media ) . '"' : '' ) . '>' . "\n";
			if ( $url !== $full ) {
				$css .= '@media ' . $media . '{.cl-hero{background-image:url("' . esc_url_raw( $url ) . '")!important}}';
			}
		}
	}
	echo '<style id="cl-hero-carga">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}, 2 );
