<?php
/**
 * Video o nota del emprendimiento (1.6.19).
 *
 * El campo «Video» de Presentación (clvide → url_video_emprendimiento) acepta también una nota u otro enlace que
 * cuente el proyecto. El sitio decide cómo mostrarlo, siempre en el mismo lugar de la ficha (después de «¿Quiénes
 * somos?»): video de YouTube o Vimeo → reproductor (gjiqzh); cualquier otro enlace → tarjeta que lo abre (vnota0).
 * «Sitio web» (Contacto) queda para la web propia.
 *
 * Bricks: {echo:cl_vn_tipo} → 'video', 'nota' o 'nota-video' (video que no se puede mostrar en la ficha: Instagram,
 * Facebook, TikTok, un canal de YouTube), o vacío. {echo:cl_vn_texto} y {echo:cl_vn_sitio}: textos de la tarjeta.
 */

defined( 'ABSPATH' ) || exit;

// ID del video de YouTube, o ''.
function cl_vn_youtube( $url ) {
	return preg_match( '#^https?://(?:(?:www|m)\.)?(?:youtube\.com/(?:watch\?(?:[^\#]*&)?v=|shorts/|live/|embed/)|youtu\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])#i', (string) $url, $m ) ? $m[1] : '';
}

// Al guardar: los formatos de YouTube que el reproductor no reconoce pasan a la dirección común.
function cl_vn_normalizar( $url ) {
	$id = cl_vn_youtube( $url );
	return $id && ! preg_match( '#(youtu\.be/|/watch\?v=)#i', $url ) ? 'https://www.youtube.com/watch?v=' . $id : $url;
}

function cl_vn_url() {
	return trim( (string) get_post_meta( get_the_ID(), 'url_video_emprendimiento', true ) );
}

function cl_vn_tipo() {
	$url = cl_vn_url();
	if ( '' === $url ) {
		return '';
	}
	if ( cl_vn_youtube( $url ) || preg_match( '#^https?://(?:www\.|player\.)?vimeo\.com/(?:[^?\#]*/)?\d+#i', $url ) ) {
		return 'video';
	}
	return preg_match( '#^https?://(?:[a-z0-9-]+\.)*(?:youtube\.com|vimeo\.com|tiktok\.com|fb\.watch|instagram\.com/(?:[^/]+/)?reel|facebook\.com/(?:watch|reel|share/[vr]|[^/]+/videos))#i', $url ) ? 'nota-video' : 'nota';
}

function cl_vn_texto() {
	if ( 'nota-video' === cl_vn_tipo() ) {
		return 'Mirá el video';
	}
	return preg_match( '#(^|\.)(instagram|facebook)\.com$#', cl_vn_sitio() ) ? 'Mirá la publicación' : 'Mirá la nota';
}

// «teledoce.com»
function cl_vn_sitio() {
	return preg_replace( '/^(www|m)\./i', '', strtolower( (string) wp_parse_url( cl_vn_url(), PHP_URL_HOST ) ) );
}

add_filter( 'bricks/code/echo_function_names', function ( $names ) {
	return array_merge( (array) $names, array( 'cl_vn_tipo', 'cl_vn_texto', 'cl_vn_sitio' ) );
} );
