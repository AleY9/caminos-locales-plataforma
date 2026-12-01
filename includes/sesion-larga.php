<?php
/**
 * Sesión recordada de 6 meses para emprendedores (1.5.1).
 *
 * Con «Recordarme» (en /acceso/) y al crear la cuenta con una invitación (que ya entra con «recordarme»), WordPress
 * deja la sesión abierta 14 días. Los emprendedores entran cada tanto y después no recuerdan la contraseña: para
 * ellos la sesión recordada dura 6 meses. Se corta al cerrar sesión o al cambiar la contraseña.
 * Administradores y demás perfiles siguen con 14 días. Sin «Recordarme», la sesión termina al cerrar el navegador.
 */

defined( 'ABSPATH' ) || exit;

define( 'CLP_SESION_DIAS', 180 );

add_filter( 'auth_cookie_expiration', function ( $segundos, $user_id, $recordar ) {
	if ( ! $recordar ) {
		return $segundos;
	}
	$u = get_userdata( (int) $user_id );
	if ( ! $u || user_can( $u, 'manage_options' ) ) {
		return $segundos;
	}
	if ( array_intersect( array( 'cl_emprendedor', 'cl_emprendedor_pendiente' ), (array) $u->roles ) ) {
		return CLP_SESION_DIAS * DAY_IN_SECONDS;
	}
	return $segundos;
}, 10, 3 );
