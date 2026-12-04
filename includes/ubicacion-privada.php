<?php
/**
 * Ubicación privada (1.4.2).
 *
 * En el paso Ubicación del panel, el emprendedor elige si muestra la ubicación exacta en la web
 * (radio clubpu del formulario pqgjw0: «Sí, mostrar mapa y cómo llegar» · «No, la paso por WhatsApp al confirmar
 * la reserva»). Por defecto, Sí. Con No se guarda la meta _cl_ubicacion_privada = 1 y:
 *
 * - En las páginas públicas se leen vacíos el mapa, la dirección y «Cómo llegar» del emprendimiento, y el mapa propio
 *   de sus alojamientos. Así no aparecen en ninguna ficha (emprendimiento, alojamientos, experiencias que ocurren en
 *   el emprendimiento) ni el botón «Cómo llegar». La localidad y la región se siguen viendo.
 *   En wp-admin, el panel, los correos y las tareas programadas se ven siempre (mismo criterio que el contacto oculto).
 * - {echo:cl_ubicacion_aviso} da «La ubicación exacta y cómo llegar se pasan por WhatsApp al confirmar la reserva.»
 *   en esas fichas (o '' si la ubicación es pública). En Bricks: un texto con condición «no vacío».
 * - En el panel no se piden: se ocultan el mapa y la dirección (paso Ubicación, al elegir No) y «Cómo llegar»
 *   (paso Llegar y estar), y «Ver cómo queda» y el progreso dejan de sugerirlos.
 * - Las experiencias «En otro lugar» no cambian: su lugar y su mapa son propios.
 * - 1.4.6: la vista del mapa del panel ([cl_panel_mapa]) muestra «Elegiste no mostrar la ubicación exacta…» con No.
 *
 * Solo la zona (1.5.3, idea de Ana Laura, Aurora de las Sierras): tercera opción del radio clubpu, valor «Zona».
 * Meta _cl_ubicacion_zona = 1. El emprendedor pega igual el mapa con su lugar exacto; en las páginas públicas:
 * - El mapa ('ubicacion' del emprendimiento y 'ubicacion_alojamiento' de sus alojamientos) se lee como un mapa sin
 *   lugar marcado, centrado en un punto corrido entre 0,8 y 1,8 km (fijo por emprendimiento, sale de wp_salt), con un
 *   círculo de 4 km encima (CL_ZONA_RADIO). El lugar real queda siempre adentro del círculo. El mapa queda fijo
 *   (sin arrastrar ni hacer zoom) para que el círculo no se corra.
 * - La dirección y «Cómo llegar» se leen vacíos y no hay botón «Cómo llegar» (cl_como_llegar_url da '').
 * - {echo:cl_ubicacion_aviso} da el aviso de zona aproximada.
 * - Si el mapa guardado no tiene coordenadas (p. ej. solo un nombre), no se muestra mapa (como la privada).
 * Límite: si el lugar figura como negocio en Google Maps, Google puede mostrar su ícono en el mapa.
 */

defined( 'ABSPATH' ) || exit;

function cl_ubicacion_campos() {
	return array( 'ubicacion', 'direccion_o_punto_de_encuentro', 'como_llegar' );
}

function cl_ubicacion_es_privada( $emp_id ) {
	return $emp_id && '1' === (string) get_post_meta( (int) $emp_id, '_cl_ubicacion_privada', true );
}

// 1.5.3: «Solo la zona».
define( 'CL_ZONA_RADIO', 4000 ); // metros
define( 'CL_ZONA_ZOOM', 11 );

function cl_ubicacion_es_zona( $emp_id ) {
	return $emp_id && ! cl_ubicacion_es_privada( $emp_id ) && '1' === (string) get_post_meta( (int) $emp_id, '_cl_ubicacion_zona', true );
}

// Valor del radio clubpu: Sí · Zona · No.
function cl_ubicacion_modo( $emp_id ) {
	if ( cl_ubicacion_es_privada( $emp_id ) ) {
		return 'No';
	}
	return cl_ubicacion_es_zona( $emp_id ) ? 'Zona' : 'Sí';
}

// Coordenadas (lat, lng) de una URL de mapa guardada, o null.
function cl_ubicacion_coords( $url ) {
	$url = (string) $url;
	if ( preg_match( '/!2d(-?[0-9.]+)!3d(-?[0-9.]+)/', $url, $m ) ) {                                  // embed?pb=
		return array( (float) $m[2], (float) $m[1] );
	}
	if ( preg_match( '/[?&](?:q|ll)=(-?\d{1,3}\.\d+)(?:,|%2C)(?:\s|\+|%20)*(-?\d{1,3}\.\d+)/i', $url, $m ) ) { // ?q=lat,lng
		return array( (float) $m[1], (float) $m[2] );
	}
	return null;
}

// URL de mapa de zona: sin lugar marcado, centrada en el punto corrido. '' si no hay coordenadas.
function cl_ubicacion_zona_url( $emp_id, $url ) {
	$c = cl_ubicacion_coords( $url );
	if ( ! $c ) {
		return '';
	}
	$h    = hash( 'sha256', wp_salt( 'auth' ) . '|cl-zona|' . (int) $emp_id );
	$ang  = hexdec( substr( $h, 0, 4 ) ) / 65535 * 2 * M_PI;
	$dist = 800 + hexdec( substr( $h, 4, 4 ) ) / 65535 * 1000; // entre 0,8 y 1,8 km
	$lat  = round( $c[0] + $dist * cos( $ang ) / 111320, 5 );
	$lng  = round( $c[1] + $dist * sin( $ang ) / ( 111320 * cos( deg2rad( $c[0] ) ) ), 5 );
	return 'https://www.google.com/maps/embed?pb=!1m10!1m8!1m3!1d211068!2d' . $lng . '!3d' . $lat
		. '!3m2!1i1024!2i768!4f13.1!6i' . CL_ZONA_ZOOM . '!3m1!1ses!5m1!1ses';
}

function cl_ubicacion_url_es_zona( $url ) {
	return (bool) preg_match( '/!4f13\.1!6i\d+!3m1!1ses!5m1!1ses$/', (string) $url );
}

// Mapa de zona con el círculo encima. El contenedor ocupa el lugar del iframe (position:absolute; inset:0).
function cl_ubicacion_zona_html( $url, $titulo = 'Zona aproximada' ) {
	$c = cl_ubicacion_coords( $url );
	if ( ! $c ) {
		return '';
	}
	$mpp = 156543.03392 * cos( deg2rad( $c[0] ) ) / pow( 2, CL_ZONA_ZOOM ); // metros por píxel
	$r   = (int) round( CL_ZONA_RADIO / $mpp );
	return '<div class="cl-zona" style="position:absolute;inset:0;overflow:hidden">'
		. '<iframe src="' . esc_url( $url ) . '" title="' . esc_attr( $titulo ) . '" loading="lazy" tabindex="-1" referrerpolicy="no-referrer-when-downgrade" style="border:0;width:100%;height:100%;pointer-events:none"></iframe>'
		. '<span aria-hidden="true" style="position:absolute;left:50%;top:50%;width:' . ( 2 * $r ) . 'px;height:' . ( 2 * $r ) . 'px;margin:-' . $r . 'px 0 0 -' . $r . 'px;border-radius:50%;background:rgba(84,130,53,.25);border:2px solid rgba(64,110,40,.9);pointer-events:none"></span>'
		. '<span style="position:absolute;left:8px;bottom:26px;background:#fff;border-radius:6px;padding:3px 8px;font-size:13px;color:#2f3b39;box-shadow:0 1px 3px rgba(0,0,0,.2)">Zona aproximada</span>'
		. '</div>';
}

// Emprendimiento al que corresponde una ficha (sin pedir que esté publicado).
function cl_ubicacion_emp_de( $post_id ) {
	$post_id = (int) $post_id;
	$tipo    = get_post_type( $post_id );
	if ( 'emprendimientos' === $tipo ) {
		return $post_id;
	}
	if ( 'alojamiento' === $tipo ) {
		$rel   = get_post_meta( $post_id, 'emprendimiento_correspondiente', true );
		$first = is_array( $rel ) ? reset( $rel ) : $rel;
		$id    = absint( is_object( $first ) ? $first->ID : $first );
		return ( $id && 'emprendimientos' === get_post_type( $id ) ) ? $id : 0;
	}
	if ( 'evento' === $tipo && function_exists( 'cl_ev_emp_de' ) ) {
		if ( function_exists( 'cl_ev_en_otro_lugar' ) && cl_ev_en_otro_lugar( $post_id ) ) {
			return 0; // Su lugar es propio.
		}
		return cl_ev_emp_de( $post_id );
	}
	return 0;
}

// En las páginas públicas, el mapa, la dirección y «Cómo llegar» se leen vacíos (privada)
// o el mapa se lee como mapa de zona (1.5.3).
add_filter( 'get_post_metadata', function ( $valor, $id, $clave, $single ) {
	static $campos = null, $dentro = false;
	if ( $dentro ) {
		return $valor;
	}
	if ( null === $campos ) {
		$campos = cl_ubicacion_campos();
	}
	if ( 'ubicacion_alojamiento' === $clave ) {
		if ( 'alojamiento' !== get_post_type( $id ) || ! function_exists( 'cl_contacto_filtrar' ) || ! cl_contacto_filtrar() ) {
			return $valor;
		}
		$emp = cl_ubicacion_emp_de( $id );
	} elseif ( in_array( $clave, $campos, true ) ) {
		if ( 'emprendimientos' !== get_post_type( $id ) || ! function_exists( 'cl_contacto_filtrar' ) || ! cl_contacto_filtrar() ) {
			return $valor;
		}
		$emp = (int) $id;
	} else {
		return $valor;
	}
	if ( cl_ubicacion_es_zona( $emp ) && in_array( $clave, array( 'ubicacion', 'ubicacion_alojamiento' ), true ) ) {
		$dentro = true;
		$raw    = get_post_meta( $id, $clave, true );
		$dentro = false;
		$zona   = '' === trim( (string) $raw ) ? '' : cl_ubicacion_zona_url( $emp, $raw );
		return $single ? array( $zona ) : ( $zona ? array( $zona ) : array() );
	}
	if ( ! cl_ubicacion_es_privada( $emp ) && ! cl_ubicacion_es_zona( $emp ) ) {
		return $valor;
	}
	return $single ? array( '' ) : array();
}, 10, 4 );

// {echo:cl_ubicacion_aviso} → aviso para el visitante, o ''.
function cl_ubicacion_aviso( $post_id = 0 ) {
	$post_id = absint( $post_id ) ? absint( $post_id ) : get_the_ID();
	$emp     = $post_id ? cl_ubicacion_emp_de( $post_id ) : 0;
	if ( $emp && cl_ubicacion_es_zona( $emp ) ) {
		return 'El mapa muestra la zona aproximada. La ubicación exacta y cómo llegar se pasan por WhatsApp al confirmar la reserva.';
	}
	if ( ! $emp || ! cl_ubicacion_es_privada( $emp ) ) {
		return '';
	}
	return 'La ubicación exacta y cómo llegar se pasan por WhatsApp al confirmar la reserva.';
}

add_filter( 'bricks/code/echo_function_names', function ( $names ) {
	return array_merge( (array) $names, array( 'cl_ubicacion_aviso' ) );
} );

// Guarda la elección desde el panel (valor del radio clubpu: Sí / Zona / No). Devuelve true si cambió.
function cl_ubicacion_guardar( $emp_id, $valor ) {
	$valor = is_array( $valor ) ? reset( $valor ) : $valor;
	$valor = sanitize_text_field( (string) $valor );
	if ( ! in_array( $valor, array( 'Sí', 'Zona', 'No' ), true ) || $valor === cl_ubicacion_modo( $emp_id ) ) {
		return false;
	}
	if ( 'No' === $valor ) {
		update_post_meta( $emp_id, '_cl_ubicacion_privada', '1' );
	} else {
		delete_post_meta( $emp_id, '_cl_ubicacion_privada' );
	}
	if ( 'Zona' === $valor ) {
		update_post_meta( $emp_id, '_cl_ubicacion_zona', '1' );
	} else {
		delete_post_meta( $emp_id, '_cl_ubicacion_zona' );
	}
	return true;
}

// Panel: con No no se piden el mapa, la dirección ni «Cómo llegar».
// En el paso Ubicación se ocultan al momento de elegir No (CSS :has()); en Llegar y estar, si ya está guardado.
// En la ficha de servicio (ficha compacta) la pregunta no se muestra: no recibe visitantes en un lugar.
add_action( 'wp_footer', function () {
	if ( ! is_page() || ! function_exists( 'cl_panel_es_pagina' ) || ! cl_panel_es_pagina() || ! function_exists( 'cl_panel_emp_id' ) ) {
		return;
	}
	$emp = cl_panel_emp_id();
	$css = '.brxe-form:has([name^="form-field-clubpu"][value="No"]:checked) .form-group:is(:has([name="form-field-clmapa"]),:has([name="form-field-cldire"]),:has(+ .form-group [name="form-field-clmapa"])){display:none!important}';
	// 1.4.6: vista del mapa ([cl_panel_mapa]): con No, el mensaje «Elegiste no mostrar…» en lugar del mapa.
	$css .= '.cl-mapa-priv{display:none}body:has([name^="form-field-clubpu"][value="No"]:checked) .cl-mapa-pub{display:none}body:has([name^="form-field-clubpu"][value="No"]:checked) .cl-mapa-priv{display:block}';
	// 1.5.3: con «Zona» se pide el mapa (para calcular la zona) pero no la dirección; la vista muestra la zona.
	$css .= '.brxe-form:has([name^="form-field-clubpu"][value="Zona"]:checked) .form-group:has([name="form-field-cldire"]){display:none!important}';
	$css .= '.brxe-form .form-group:has([name^="form-field-clubpu"]) .options-wrapper{flex-direction:column;gap:4px}'; // tres opciones largas, una abajo de otra
	$css .= '.cl-mapa-zona{display:none}body:has([name^="form-field-clubpu"][value="Zona"]:checked) .cl-mapa-pub{display:none}body:has([name^="form-field-clubpu"][value="Zona"]:checked) .cl-mapa-zona{display:block}';
	if ( $emp && function_exists( 'cl_es_servicio' ) && cl_es_servicio( $emp ) ) {
		$css .= '.brxe-form .form-group:has([name^="form-field-clubpu"]){display:none!important}';
	}
	if ( $emp && ( cl_ubicacion_es_privada( $emp ) || cl_ubicacion_es_zona( $emp ) ) ) {
		$css .= '.brxe-form .form-group:is(:has([name="form-field-cllleg"]),:has([name="form-field-cllleg"]) + .form-group){display:none!important}';
	}
	echo '<style>' . $css . '</style>';
}, 20 );
