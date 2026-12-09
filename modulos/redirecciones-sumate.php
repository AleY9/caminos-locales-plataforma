<?php
// Módulo de Caminos Locales Plataforma. Antes: snippet 25 «CL – Redirecciones de Sumate» de Code Snippets (código sin cambios).
defined( 'ABSPATH' ) || exit;

/**
 * CL – Redirecciones de Sumate (v1, 29/09/2026)
 * Code Snippets: tipo PHP, "Ejecutar solo en el sitio" (front-end). Sin <?php.
 * Direcciones viejas de alta y planes → páginas nuevas (301).
 * Solo redirige si la página de destino está publicada (se puede activar antes de publicar).
 * Páginas: Sumate 28429 (/sumate/), Pedí sumarte 28427 (/pedi-sumarte/).
 * Después de activarlo: purgar LiteSpeed.
 */
add_action( 'template_redirect', function () {
	$destinos = array(
		'planes-de-suscripcion-2025' => 28429, // Sumate
		'planes'                     => 28429, // Sumate
		'registro'                   => 28427, // Pedí sumarte
		'propuesta'                  => 'quienes-somos', // 1.5.4: Propuesta (2056, en borrador) → Quiénes somos. 1.6.8: por dirección (en el staging tiene otro ID)
		'experiencias'               => 10272, // 1.5.7: /experiencias/ → listado de Experiencias (/agenda/), hasta el cambio de direcciones
	);
	$ruta = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ), '/' );
	if ( ! isset( $destinos[ $ruta ] ) ) {
		return;
	}
	$id = $destinos[ $ruta ];
	if ( is_string( $id ) ) {
		$pagina = get_page_by_path( $id );
		$id     = $pagina ? (int) $pagina->ID : 0;
	}
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		return;
	}
	wp_safe_redirect( get_permalink( $id ), 301 );
	exit;
}, 1 );