<?php
/**
 * Carga rápida de las fotos que se ven al abrir cada página (1.6.16 y 1.6.17).
 *
 * Bricks carga los fondos y las imágenes en diferido: salen del servidor sin foto y recién se piden cuando corre su JS.
 * En lo que se ve arriba de todo eso se notaba en la primera visita (hero en blanco, tarjetas vacías).
 *
 * - Fichas, Inicio y entradas del blog: la foto grande no va en diferido y se precarga desde el <head>, con prioridad
 *   alta y en la medida más chica que alcanza para la pantalla. En las fichas, en compu, el fondo es verde mientras llega.
 * - Listados: las primeras tarjetas no van en diferido. El resto de la página sigue igual.
 *
 * Sin cambios en Bricks. El CSS del hero está en el bloque «cl-hero» del CSS general (ver includes/hero.php).
 */

defined( 'ABSPATH' ) || exit;

/**
 * Elementos de la plantilla o página que se está usando (contenido de Bricks).
 */
function cl_carga_elementos() {
	static $els = null;
	if ( null !== $els ) {
		return $els;
	}
	if ( ! class_exists( '\Bricks\Database' ) ) {
		return array();
	}
	$id  = isset( \Bricks\Database::$active_templates['content'] ) ? (int) \Bricks\Database::$active_templates['content'] : 0;
	$id  = $id ? $id : ( is_singular() || is_home() ? (int) get_queried_object_id() : 0 );
	$els = $id ? (array) \Bricks\Database::get_data( $id, 'content' ) : array();
	return $els;
}

/**
 * Foto grande del comienzo de la página: array( 'id' => elemento, 'foto' => adjunto, 'ficha' => bool ) o array().
 * - Fichas: la sección cl-hero, con la foto principal. (La ficha compacta de servicios no la tiene.)
 * - Páginas (p. ej. Inicio): la primera sección, si tiene una foto de la biblioteca de fondo.
 * - Entradas del blog: el fondo con la foto principal.
 */
function cl_carga_hero() {
	static $hero = null;
	if ( null !== $hero ) {
		return $hero;
	}
	if ( is_admin() || ! did_action( 'wp' ) ) {
		return array();
	}
	$hero = array();
	if ( is_singular( array( 'emprendimientos', 'alojamiento', 'evento' ) ) ) {
		foreach ( cl_carga_elementos() as $e ) {
			$c = isset( $e['settings']['_cssClasses'] ) ? $e['settings']['_cssClasses'] : '';
			if ( is_string( $c ) && in_array( 'cl-hero', explode( ' ', $c ), true ) ) {
				$hero = array( 'id' => $e['id'], 'foto' => (int) get_post_thumbnail_id( get_queried_object_id() ), 'ficha' => true );
				break;
			}
		}
	} elseif ( is_page() ) {
		foreach ( cl_carga_elementos() as $e ) {
			if ( ! empty( $e['parent'] ) ) {
				continue;
			}
			$img = isset( $e['settings']['_background']['image'] ) ? (array) $e['settings']['_background']['image'] : array();
			if ( ! empty( $img['id'] ) && empty( $img['useDynamicData'] ) && empty( $e['settings']['_conditions'] ) ) {
				$hero = array( 'id' => $e['id'], 'foto' => (int) $img['id'], 'ficha' => false );
			}
			break; // Solo la primera sección.
		}
	} elseif ( is_singular( 'post' ) ) {
		foreach ( cl_carga_elementos() as $e ) {
			$img = isset( $e['settings']['_background']['image'] ) ? (array) $e['settings']['_background']['image'] : array();
			if ( isset( $img['useDynamicData'] ) && '{featured_image}' === $img['useDynamicData'] ) {
				$hero = array( 'id' => $e['id'], 'foto' => (int) get_post_thumbnail_id( get_queried_object_id() ), 'ficha' => false );
				break;
			}
		}
	}
	return $hero;
}

/**
 * Listados que empiezan arriba en la página: bucle de Bricks => cuántas tarjetas cargan su foto enseguida
 * (dos filas en compu). Si se arma un listado nuevo, sumar acá el ID del elemento que tiene el bucle.
 */
function cl_carga_listados() {
	return array(
		'gvijrm' => 6,  // Experiencias.
		'pvnicx' => 6,  // Emprendimientos.
		'291c69' => 6,  // Alojamientos.
		'svcard' => 12, // Servicios locales (logos de 150 px).
		'hmgcyl' => 3,  // Blog.
	);
}

// ¿Se está armando una de las primeras tarjetas de un listado?
function cl_carga_tarjeta_arriba() {
	if ( ! class_exists( '\Bricks\Query' ) || ! \Bricks\Query::is_looping() ) {
		return false;
	}
	$l  = cl_carga_listados();
	$el = (string) \Bricks\Query::get_query_element_id();
	return isset( $l[ $el ] ) && (int) \Bricks\Query::get_loop_index() < $l[ $el ];
}

// Fondos: la foto grande del comienzo y las primeras tarjetas no se cargan en diferido.
add_filter( 'bricks/element/set_root_attributes', function ( $attributes, $element = null ) {
	if ( empty( $attributes['class'] ) || ! is_array( $attributes['class'] ) || ! in_array( 'bricks-lazy-hidden', $attributes['class'], true ) ) {
		return $attributes;
	}
	$hero = cl_carga_hero();
	$id   = is_object( $element ) && isset( $element->id ) ? (string) $element->id : '';
	if ( ( $hero && $id === (string) $hero['id'] ) || cl_carga_tarjeta_arriba() ) {
		$attributes['class'] = array_values( array_diff( $attributes['class'], array( 'bricks-lazy-hidden' ) ) );
	}
	return $attributes;
}, 10, 2 );

// Elemento Imagen: primeras tarjetas y logo de la ficha compacta (ssimg0).
add_filter( 'bricks/element/settings', function ( $settings, $element = null ) {
	if ( is_object( $element ) && 'image' === $element->name && ( 'ssimg0' === $element->id || cl_carga_tarjeta_arriba() ) ) {
		$settings['loading'] = 'eager';
	}
	return $settings;
}, 10, 2 );

// Archivos (categoría, región, rubro…): las dos primeras fotos. Antes que el filtro de Bricks (prioridad 10).
add_filter( 'wp_get_attachment_image_attributes', function ( $attr ) {
	static $n = 0;
	if ( is_admin() || ! ( is_category() || is_tag() || is_tax() ) || false !== strpos( isset( $attr['class'] ) ? $attr['class'] : '', 'logo' ) ) {
		return $attr;
	}
	if ( ++$n <= 2 ) {
		$attr['loading'] = 'eager';
	}
	return $attr;
}, 1 );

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
	$hero = cl_carga_hero();
	if ( ! $hero ) {
		return;
	}
	$sel  = $hero['ficha'] ? '.cl-hero' : '#brxe-' . sanitize_html_class( $hero['id'] );
	$css  = $hero['ficha'] ? '@media (min-width:768px){.cl-hero{background-color:#1f4645}}' : '';
	$foto = $hero['foto'];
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
				$css .= '@media ' . $media . '{' . $sel . '{background-image:url("' . esc_url_raw( $url ) . '")!important}}';
			}
		}
	}
	if ( $css ) {
		echo '<style id="cl-hero-carga">' . $css . '</style>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}, 2 );
