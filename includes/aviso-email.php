<?php
/**
 * 1.6.8: aviso al email anterior cuando cambia el email de un emprendimiento.
 *
 * Los cambios de nombre y de email se publican al momento (sin revisión desde la 1.0.1). Para que un cambio
 * hecho por otra persona (por ejemplo, con una contraseña robada) no pase desapercibido, al email que había
 * le llega un aviso: «Cambió el email de tu ficha. Si no fuiste vos, escribinos».
 *
 * Solo en fichas publicadas, si había un email válido y el cambio no lo hace un administrador (carga asistida).
 */
defined( 'ABSPATH' ) || exit;

// Email público de la plataforma (el que ven los emprendedores). admin_email es el personal de Ale.
if ( ! defined( 'CLP_EMAIL_PUBLICO' ) ) {
	define( 'CLP_EMAIL_PUBLICO', 'info@caminoslocales.com' );
}

add_filter( 'update_post_metadata', function ( $check, $post_id, $meta_key, $meta_value ) {
	if ( 'email-emp' !== $meta_key || 'emprendimientos' !== get_post_type( $post_id ) ) {
		return $check;
	}
	if ( 'publish' !== get_post_status( $post_id ) || current_user_can( 'edit_others_posts' ) ) {
		return $check;
	}
	$antes = trim( (string) ( function_exists( 'cl_meta_crudo' ) ? cl_meta_crudo( $post_id, 'email-emp' ) : get_post_meta( $post_id, 'email-emp', true ) ) );
	$nuevo = trim( (string) ( is_array( $meta_value ) ? reset( $meta_value ) : $meta_value ) );
	if ( '' === $antes || ! is_email( $antes ) || strtolower( $antes ) === strtolower( $nuevo ) ) {
		return $check;
	}

	static $avisados = array();
	if ( isset( $avisados[ $post_id ] ) ) {
		return $check;
	}
	$avisados[ $post_id ] = true;

	$nombre   = get_the_title( $post_id );
	$contacto = CLP_EMAIL_PUBLICO;
	$oculto   = preg_replace( '/^(.{2}).*(@.*)$/', '$1…$2', $nuevo ); // no se muestra entero el email nuevo
	$cuerpo   = '<p>Hola:</p>'
		. '<p>Cambió el email de <strong>' . esc_html( $nombre ) . '</strong> en Caminos Locales. Desde ahora, las consultas del formulario de la ficha llegan a <strong>' . esc_html( $oculto ) . '</strong>.</p>'
		. '<p>Si fuiste vos, no tenés que hacer nada.</p>'
		. '<p><strong>Si no fuiste vos</strong>, respondé este correo o escribinos a <a href="mailto:' . esc_attr( $contacto ) . '">' . esc_html( $contacto ) . '</a> y lo revisamos.</p>'
		. '<p>Caminos Locales</p>';
	wp_mail(
		$antes,
		'Cambió el email de tu ficha en Caminos Locales',
		$cuerpo,
		array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $contacto )
	);
	return $check;
}, 10, 4 );
