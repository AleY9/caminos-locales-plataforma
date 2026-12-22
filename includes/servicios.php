<?php
/**
 * Servicios locales (1.1.0).
 *
 * Dos cosas separadas:
 * - Qué hace: tiene «rubro de servicio» si tiene algún rubro que no sea Alojamiento ni Actividades
 *   (Comida, Construcción y oficios, Guía local, Servicios para alojamientos, Transporte local…).
 * - Cuánta ficha: Alojamiento y Actividades tienen siempre ficha completa. Los demás arrancan con
 *   ficha compacta y pueden elegir «ficha completa» en el paso «Qué ofrecés» (campo ficha_completa).
 *
 * - Directorio «Servicios locales»: todo el que tenga rubro de servicio (con ficha compacta o completa).
 *   Los de ficha completa llevan «Conocé el emprendimiento →»; los demás, «Más información →». Clase de Bricks del bucle: cl-loop-servicios.
 *   Lista del panel: clase cl-loop-prestadores (incluye los que se muestran solo a la red).
 *   Filtros: [cl_servicios_filtros] (?zona=slug-de-región&tipo=slug-de-rubro).
 * - Ficha compacta: plantilla de Bricks «Single Servicio». Solo ella sale de los listados de turismo.
 * - Visibilidad (solo ficha compacta): Comida siempre al público; los demás eligen «al público» o
 *   «solo a la red». Teléfono: en ficha compacta, si el prestador lo elige; a la red, siempre.
 */

defined( 'ABSPATH' ) || exit;

// ---------- Rubros y tipo de ficha ----------

function cl_srv_rubros_turismo() {
	return array( 'alojamiento', 'actividades-y-experiencias' );
}

// 1.1.3: rubros curados por el admin (Liquen Web, y a futuro diseño, fotos o drones elegidos por Ale).
// No están en «¿Qué ofrecés?»: solo se asignan desde wp-admin y el panel no los borra al guardar.
function cl_srv_rubros_curados() {
	return array( 'servicios-para-emprendimientos' );
}

function cl_srv_rubros_curados_ids() {
	$ids = array();
	foreach ( cl_srv_rubros_curados() as $slug ) {
		$t = get_term_by( 'slug', $slug, 'rubro' );
		if ( $t ) {
			$ids[] = (int) $t->term_id;
		}
	}
	return $ids;
}

// {echo:cl_srv_curado} → '1' si la ficha tiene un rubro curado (tarjeta con otro color en Bricks).
function cl_srv_curado( $id = 0 ) {
	$id = $id ? (int) $id : get_the_ID();
	return array_intersect( cl_srv_rubros( $id ), cl_srv_rubros_curados() ) ? '1' : '';
}

function cl_srv_rubros( $id ) {
	if ( ! $id || 'emprendimientos' !== get_post_type( $id ) ) {
		return array();
	}
	$slugs = wp_get_object_terms( $id, 'rubro', array( 'fields' => 'slugs' ) );
	return is_wp_error( $slugs ) ? array() : $slugs;
}

// Tiene algún rubro de servicio: aparece en «Servicios locales».
function cl_srv_tiene_rubro_servicio( $id ) {
	return (bool) array_diff( cl_srv_rubros( $id ), cl_srv_rubros_turismo() );
}

// Ficha compacta: solo rubros de servicio y no eligió la ficha completa.
function cl_es_servicio( $id ) {
	$r = cl_srv_rubros( $id );
	if ( ! $r || array_intersect( $r, cl_srv_rubros_turismo() ) ) {
		return false;
	}
	return 'Sí' !== get_post_meta( $id, 'ficha_completa', true );
}

// Con rubro de servicio y ficha completa (por turismo o por elección): lleva el sello en el directorio.
function cl_srv_con_ficha_completa( $id ) {
	return cl_srv_tiene_rubro_servicio( $id ) && ! cl_es_servicio( $id );
}

// 1.4.3: ¿se le pregunta «Tu zona de trabajo»? A la ficha de servicio, siempre (catering, viandas, delivery…).
// A la que recibe visitantes (Alojamiento o Actividades), solo si además ofrece un servicio que se traslada:
// Comida o Productos locales junto a un alojamiento se ofrecen en el lugar, y la zona es su localidad.
function cl_srv_rubros_moviles() {
	return array( 'transporte-local', 'guia', 'talleres-y-asesorias', 'servicios-para-alojamientos', 'construccion-y-oficios' );
}

// 1.4.9: rubro «Talleres y asesorías» (se va a otros predios a enseñar o asesorar). Se crea una vez.
// Los grupos de «¿Qué ofrecés?» en el panel (títulos que agrega modulos/panel.php):
// en tu lugar (turismo) · producís o cocinás (el resto) · vas a donde te necesitan (los móviles).
function cl_srv_rubro_talleres_crear() {
	if ( get_option( 'clp_rubro_talleres_149' ) || ! taxonomy_exists( 'rubro' ) ) {
		return;
	}
	if ( ! term_exists( 'talleres-y-asesorias', 'rubro' ) ) {
		wp_insert_term( 'Talleres y asesorías', 'rubro', array(
			'slug'        => 'talleres-y-asesorias',
			'description' => 'Vas a otros predios a enseñar o asesorar: talleres, charlas, recorridos técnicos (huerta, bambú, bioconstrucción…)',
		) );
	}
	update_option( 'clp_rubro_talleres_149', 1, false );
}
add_action( 'init', 'cl_srv_rubro_talleres_crear', 40 );

// Por el rubro: ficha de servicio o un servicio que se traslada. Sin preguntar nada.
function cl_srv_pide_zona_por_rubro( $id ) {
	if ( ! cl_srv_tiene_rubro_servicio( $id ) ) {
		return false;
	}
	return cl_es_servicio( $id ) || (bool) array_intersect( cl_srv_rubros( $id ), cl_srv_rubros_moviles() );
}

// 1.4.7: ¿se le hace la pregunta «¿También trabajás fuera de tu lugar?»? A quien tiene un rubro de servicio pero,
// por el rubro, no se le pide la zona (p. ej. Productos locales con Actividades: recorridos, talleres o
// asesoramiento en otros predios).
function cl_srv_pregunta_fuera( $id ) {
	return cl_srv_tiene_rubro_servicio( $id ) && ! cl_srv_pide_zona_por_rubro( $id );
}

function cl_srv_trabaja_fuera( $id ) {
	return 'Sí' === get_post_meta( $id, 'servicio_fuera', true );
}

// Se pide (y se muestra) la zona de trabajo: por el rubro o porque contestó que también trabaja fuera de su lugar.
function cl_srv_pide_zona( $id ) {
	return cl_srv_pide_zona_por_rubro( $id ) || ( cl_srv_pregunta_fuera( $id ) && cl_srv_trabaja_fuera( $id ) );
}

// 1.4.7: las fichas a las que la 1.4.3 les sacó la zona pero que tienen guardado un alcance más allá de su localidad
// o una aclaración quedan con «Sí, también voy a otros lugares». Así no pierden lo que escribieron y lo pueden editar.
// Una vez. «Solo en mi localidad» sin aclaración no cuenta (la zona es su localidad: el caso de la 1.4.3).
add_action( 'init', function () {
	if ( get_option( 'clp_fuera_147' ) ) {
		return;
	}
	$ids = get_posts( array( 'post_type' => 'emprendimientos', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) );
	foreach ( $ids as $id ) {
		if ( '' !== (string) get_post_meta( $id, 'servicio_fuera', true ) || ! cl_srv_pregunta_fuera( $id ) ) {
			continue;
		}
		$alc  = (string) get_post_meta( $id, 'servicio_alcance', true );
		$nota = trim( (string) get_post_meta( $id, 'servicio_zona_nota', true ) );
		if ( '' !== $nota || in_array( $alc, array( 'Hasta cierta distancia', 'En mi región', 'En toda la región', 'En todo el país' ), true ) ) {
			update_post_meta( $id, 'servicio_fuera', 'Sí' );
			update_post_meta( $id, '_servicio_fuera', 'field_cl_srv_fuera' );
		}
	}
	update_option( 'clp_fuera_147', 1, false );
}, 31 );

function cl_srv_es_comida( $id ) {
	return has_term( 'comida', 'rubro', $id );
}

// Aparece en el directorio público.
function cl_srv_es_publico( $id ) {
	if ( ! cl_srv_tiene_rubro_servicio( $id ) ) {
		return false;
	}
	if ( ! cl_es_servicio( $id ) ) {
		return true; // La ficha completa ya es pública.
	}
	return cl_srv_es_comida( $id ) || 'No' !== get_post_meta( $id, 'servicio_publico', true );
}

// Metas ocultas para filtrar rápido (1/0):
// _cl_servicio = ficha compacta · _cl_en_servicios = rubro de servicio · _cl_servicio_pub = en el directorio público.
function cl_srv_sincronizar( $id ) {
	if ( 'emprendimientos' !== get_post_type( $id ) ) {
		return;
	}
	update_post_meta( $id, '_cl_servicio', cl_es_servicio( $id ) ? '1' : '0' );
	update_post_meta( $id, '_cl_en_servicios', cl_srv_tiene_rubro_servicio( $id ) ? '1' : '0' );
	update_post_meta( $id, '_cl_servicio_pub', cl_srv_es_publico( $id ) ? '1' : '0' );
}

add_action( 'set_object_terms', function ( $id, $terms, $tt_ids, $taxonomy ) {
	if ( 'rubro' === $taxonomy ) {
		cl_srv_sincronizar( $id );
	}
}, 10, 4 );
add_action( 'updated_post_meta', 'cl_srv_meta_cambio', 10, 3 );
add_action( 'added_post_meta', 'cl_srv_meta_cambio', 10, 3 );
function cl_srv_meta_cambio( $mid, $id, $key ) {
	if ( in_array( $key, array( 'servicio_publico', 'ficha_completa' ), true ) ) {
		cl_srv_sincronizar( $id );
	}
}
add_action( 'save_post_emprendimientos', function ( $id ) {
	if ( ! wp_is_post_revision( $id ) ) {
		cl_srv_sincronizar( $id );
	}
}, 30 );

// Cuando cambia la regla: recalcula las metas de todos los emprendimientos.
define( 'CL_SRV_REGLA', '2' );
add_action( 'init', function () {
	if ( get_option( 'cl_srv_sync' ) === CLP_VERSION . '-' . CL_SRV_REGLA ) {
		return;
	}
	$ids = get_posts( array( 'post_type' => 'emprendimientos', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) );
	foreach ( $ids as $id ) {
		cl_srv_sincronizar( $id );
	}
	update_option( 'cl_srv_sync', CLP_VERSION . '-' . CL_SRV_REGLA, false );
}, 30 );

// ---------- Campos ACF ----------

function cl_srv_alcances() {
	return array( 'Solo en mi localidad', 'Hasta cierta distancia', 'En mi región', 'En todo el país' );
}

// 1.1.8: «En toda la región» pasó a «En mi región». Se cambia una vez en las fichas que ya lo tenían.
add_action( 'init', function () {
	if ( get_option( 'clp_alcance_118' ) ) {
		return;
	}
	global $wpdb;
	$wpdb->update( $wpdb->postmeta, array( 'meta_value' => 'En mi región' ), array( 'meta_key' => 'servicio_alcance', 'meta_value' => 'En toda la región' ) );
	update_option( 'clp_alcance_118', 1, false );
} );

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	$alc = cl_srv_alcances();
	acf_add_local_field_group( array(
		'key'      => 'group_cl_servicio',
		'title'    => 'Servicio: ficha, zona y visibilidad',
		'fields'   => array(
			array( 'key' => 'field_cl_srv_ficha', 'name' => 'ficha_completa', 'label' => 'Ficha completa', 'type' => 'radio', 'choices' => array( 'No' => 'No, ficha compacta', 'Sí' => 'Sí, ficha completa' ), 'default_value' => 'No', 'instructions' => 'Solo cuenta si no tiene Alojamiento ni Actividades (esos siempre tienen ficha completa).' ),
			array( 'key' => 'field_cl_srv_fuera', 'name' => 'servicio_fuera', 'label' => 'También trabaja fuera de su lugar', 'type' => 'radio', 'choices' => array( 'No' => 'No, solo en su lugar', 'Sí' => 'Sí, también va a otros lugares' ), 'allow_null' => 1, 'instructions' => 'Solo cuenta si el rubro no pide la zona (1.4.7). Con Sí se ven la zona y la aclaración.' ),
			array( 'key' => 'field_cl_srv_alcance', 'name' => 'servicio_alcance', 'label' => 'Hasta dónde llega', 'type' => 'select', 'choices' => array_combine( $alc, $alc ), 'allow_null' => 1 ),
			array( 'key' => 'field_cl_srv_km', 'name' => 'servicio_km', 'label' => 'Kilómetros', 'type' => 'number', 'min' => 1, 'max' => 500,
				'conditional_logic' => array( array( array( 'field' => 'field_cl_srv_alcance', 'operator' => '==', 'value' => 'Hasta cierta distancia' ) ) ) ),
			array( 'key' => 'field_cl_srv_nota', 'name' => 'servicio_zona_nota', 'label' => 'Aclaración de la zona', 'type' => 'text', 'maxlength' => 150 ),
			array( 'key' => 'field_cl_srv_publico', 'name' => 'servicio_publico', 'label' => 'Se muestra al público', 'type' => 'radio', 'choices' => array( 'Sí' => 'Sí, al público', 'No' => 'Solo a emprendedores de la red' ), 'default_value' => 'Sí', 'instructions' => 'Solo ficha compacta. Comida se muestra siempre.' ),
			array( 'key' => 'field_cl_srv_tel', 'name' => 'telefono_publico', 'label' => 'Publicar el teléfono en la web', 'type' => 'radio', 'choices' => array( 'Sí' => 'Sí', 'No' => 'No' ), 'default_value' => 'No', 'instructions' => 'Solo ficha compacta. A los emprendedores de la red se les muestra siempre.' ),
			array( 'key' => 'field_cl_srv_extra', 'name' => 'imagen_extra', 'label' => 'Imagen extra', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium', 'library' => 'all', 'instructions' => 'Solo ficha compacta (1.1.6). Opcional, vertical 4:5: un afiche o una foto. Se ve en la ventana, antes del mapa; si no hay foto principal, también en la tarjeta.' ),
		),
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'emprendimientos' ) ) ),
		'position' => 'side',
	) );
} );

// ---------- Datos para las tarjetas y la ficha ({echo:…}) ----------

add_filter( 'bricks/code/echo_function_names', function ( $names ) {
	return array_merge( (array) $names, array( 'cl_srv_zona', 'cl_srv_zona_nota', 'cl_srv_tipo', 'cl_srv_tel', 'cl_srv_wa', 'cl_srv_es_red', 'cl_srv_completa', 'cl_srv_ventana', 'cl_srv_facebook_url', 'cl_srv_curado' ) );
} );

// «Aiguá y hasta 30 km» · «Aiguá · región Este» · «Aiguá · todo el país». Sin «toda la» para las regiones (Ale, 05/11).
// 1.4.7: si no se le pide la zona, solo la localidad (lo que se ve tiene que poder editarse en el panel).
function cl_srv_zona( $id = 0 ) {
	$id   = $id ? (int) $id : get_the_ID();
	$loc  = trim( (string) get_post_meta( $id, 'localidad', true ) );
	$reg  = wp_get_object_terms( $id, 'region', array( 'fields' => 'names' ) );
	$reg  = is_wp_error( $reg ) || ! $reg ? '' : $reg[0];
	$alc  = cl_srv_pide_zona( $id ) ? get_post_meta( $id, 'servicio_alcance', true ) : '';
	$km   = (int) get_post_meta( $id, 'servicio_km', true );
	$base = '' !== $loc ? $loc : $reg;
	switch ( $alc ) {
		case 'Hasta cierta distancia':
			return $km ? trim( $base . ' y hasta ' . $km . ' km' ) : $base;
		case 'En mi región':
		case 'En toda la región': // valor anterior a 1.1.8
			return $reg ? ( $loc ? $loc . ' · región ' . $reg : 'Región ' . $reg ) : $base;
		case 'En todo el país':
			return $base ? $base . ' · todo el país' : 'Todo el país';
		default:
			return $base;
	}
}

function cl_srv_zona_nota( $id = 0 ) {
	$id = $id ? (int) $id : get_the_ID();
	return cl_srv_pide_zona( $id ) ? (string) get_post_meta( $id, 'servicio_zona_nota', true ) : '';
}

// Rubros de servicio: «Comida · Guía local».
function cl_srv_tipo( $id = 0 ) {
	$id    = $id ? (int) $id : get_the_ID();
	$terms = wp_get_object_terms( $id, 'rubro' );
	if ( is_wp_error( $terms ) ) {
		return '';
	}
	$n = array();
	foreach ( $terms as $t ) {
		if ( 'otro' !== $t->slug && ! in_array( $t->slug, cl_srv_rubros_turismo(), true ) ) {
			$n[] = $t->name;
		}
	}
	return implode( ' · ', $n );
}

// Tarjeta: '1' si tiene perfil de emprendimiento («Conocé el emprendimiento →»); vacío si es ficha compacta («Más información →»).
function cl_srv_completa( $id = 0 ) {
	$id = $id ? (int) $id : get_the_ID();
	return cl_srv_con_ficha_completa( $id ) ? '1' : '';
}

// Tarjeta del directorio: '1' si al tocarla se abre la ventana (ficha compacta).
function cl_srv_ventana( $id = 0 ) {
	$id = $id ? (int) $id : get_the_ID();
	return cl_es_servicio( $id ) ? '1' : '';
}

// Facebook: acepta @usuario, usuario o el enlace entero.
function cl_srv_facebook_url( $id = 0 ) {
	$id = $id ? (int) $id : get_the_ID();
	$v  = trim( (string) get_post_meta( $id, 'facebookemp', true ) );
	if ( '' === $v ) {
		return '';
	}
	if ( preg_match( '#^https?://#i', $v ) ) {
		return esc_url_raw( $v );
	}
	$v = preg_replace( '#^(www\.)?facebook\.com/#i', '', ltrim( $v, '@' ) );
	return 'https://www.facebook.com/' . rawurlencode( $v );
}

// Quien mira es de la red (emprendedor o administrador).
function cl_srv_es_red() {
	return function_exists( 'cl_panel_puede_usar' ) && cl_panel_puede_usar() ? '1' : '';
}

// Teléfono: el público lo ve si está marcado «Se muestra en la web» (1.2.0, antes telefono_publico solo en
// la compacta); a la red, siempre.
function cl_srv_tel( $id = 0 ) {
	$id  = $id ? (int) $id : get_the_ID();
	$tel = trim( (string) ( function_exists( 'cl_meta_crudo' ) ? cl_meta_crudo( $id, 'telefono_contacto' ) : get_post_meta( $id, 'telefono_contacto', true ) ) );
	if ( '' === $tel ) {
		return '';
	}
	$publico = function_exists( 'cl_contacto_visible' ) ? cl_contacto_visible( $id, 'telefono_contacto' ) : ( ! cl_es_servicio( $id ) || 'Sí' === get_post_meta( $id, 'telefono_publico', true ) );
	if ( ! $publico && ! cl_srv_es_red() ) {
		return '';
	}
	// 1.1.5: con formato (+598 99 247 249), igual que en la ventana.
	return function_exists( 'cl_tel_mostrar' ) && cl_tel_mostrar( $id ) ? cl_tel_mostrar( $id ) : $tel;
}

// Enlace de WhatsApp para el teléfono visible (vacío si no hay).
function cl_srv_wa( $id = 0 ) {
	$d = preg_replace( '/\D+/', '', cl_srv_tel( $id ) );
	if ( '' === $d ) {
		return '';
	}
	if ( 0 === strpos( $d, '0' ) ) {
		$d = '598' . substr( $d, 1 ); // 099 123 456 → 59899123456
	} elseif ( 8 === strlen( $d ) && '9' === $d[0] ) {
		$d = '598' . $d;
	}
	// 1.6.8: con un fijo no hay botón de WhatsApp.
	if ( function_exists( 'cl_tel_es_celular' ) && ! cl_tel_es_celular( $d ) ) {
		return '';
	}
	return 'https://wa.me/' . $d;
}

// ---------- Listados ----------

function cl_srv_tiene_clase( $settings, $clase ) {
	$c = isset( $settings['_cssClasses'] ) ? (string) $settings['_cssClasses'] : '';
	return in_array( $clase, preg_split( '/\s+/', $c ), true );
}

// IDs de fichas con una meta en '1' (una consulta liviana por carga de página).
function cl_listado_ids_con_meta( $clave ) {
	static $cache = array();
	if ( ! isset( $cache[ $clave ] ) ) {
		global $wpdb;
		$cache[ $clave ] = array_map( 'intval', $wpdb->get_col( $wpdb->prepare( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = %s AND meta_value = '1'", $clave ) ) );
	}
	return $cache[ $clave ];
}

// Saca de un listado las fichas que tienen esa meta en '1'.
function cl_listado_excluir( $qv, $clave ) {
	$ids = cl_listado_ids_con_meta( $clave );
	if ( $ids ) {
		$qv['post__not_in'] = array_values( array_unique( array_merge( array_map( 'intval', (array) ( $qv['post__not_in'] ?? array() ) ), $ids ) ) );
	}
	return $qv;
}

add_filter( 'bricks/posts/query_vars', function ( $qv, $settings, $element_id ) {
	$servicios   = cl_srv_tiene_clase( $settings, 'cl-loop-servicios' );
	$prestadores = cl_srv_tiene_clase( $settings, 'cl-loop-prestadores' );

	// Listados de turismo: sin las fichas compactas.
	if ( ! $servicios && ! $prestadores ) {
		$tipos = (array) ( $qv['post_type'] ?? array() );
		if ( in_array( 'emprendimientos', $tipos, true ) && ( in_array( $element_id, array( 'pvnicx', 'gcwygx' ), true ) || cl_srv_tiene_clase( $settings, 'cl-loop-turismo' ) ) ) {
			// Por ID y no por meta_query: cada grupo OR con NOT EXISTS suma un JOIN sin clave y la consulta se cuelga.
			$qv = cl_listado_excluir( $qv, '_cl_servicio' );
		}
		return $qv;
	}

	if ( $prestadores && ! cl_srv_es_red() ) {
		$qv['post__in'] = array( 0 ); // La lista del panel es solo para la red.
		return $qv;
	}

	$qv['post_type']   = 'emprendimientos';
	$qv['post_status'] = 'publish';
	// 1.4.0: orden aleatorio que cambia una vez por día, como el resto de los listados («el orden nunca se vende»).
	$qv['orderby']     = function_exists( 'cl_orden_semilla' ) ? 'RAND(' . cl_orden_semilla() . ')' : 'title';
	unset( $qv['order'] );
	$qv['meta_query']  = array(
		array( 'key' => $servicios ? '_cl_servicio_pub' : '_cl_en_servicios', 'value' => '1' ),
	);

	// Tipo de servicio.
	$tipo = isset( $_GET['tipo'] ) ? sanitize_title( wp_unslash( $_GET['tipo'] ) ) : '';
	if ( $tipo && ! in_array( $tipo, cl_srv_rubros_turismo(), true ) && term_exists( $tipo, 'rubro' ) ) {
		$qv['tax_query'] = array( array( 'taxonomy' => 'rubro', 'field' => 'slug', 'terms' => $tipo ) );
	}

	// Zona: los de esa región, más los que llegan a todo el país o tienen región Nacional.
	$zona = isset( $_GET['zona'] ) ? sanitize_title( wp_unslash( $_GET['zona'] ) ) : '';
	if ( $zona && term_exists( $zona, 'region' ) ) {
		$base      = array( 'post_type' => 'emprendimientos', 'post_status' => 'publish', 'numberposts' => -1, 'fields' => 'ids', 'meta_query' => $qv['meta_query'] );
		$en_region = get_posts( $base + array( 'tax_query' => array( array( 'taxonomy' => 'region', 'field' => 'slug', 'terms' => array_unique( array( $zona, 'nacional' ) ) ) ) ) );
		$pais      = get_posts( array_merge( $base, array( 'meta_query' => array( 'relation' => 'AND', $qv['meta_query'][0], array( 'key' => 'servicio_alcance', 'value' => 'En todo el país' ) ) ) ) );
		$pais           = array_filter( $pais, 'cl_srv_pide_zona' ); // 1.4.7: el alcance solo cuenta si se le pide la zona
		$ids            = array_values( array_unique( array_merge( $en_region, $pais ) ) );
		$qv['post__in'] = $ids ? $ids : array( 0 );
	}
	return $qv;
}, 10, 3 );

// Íconos de línea (24 × 24) para los tipos de servicio. Provisorios, hasta tener los propios.
function cl_srv_icono( $slug ) {
	$p = array(
		'todos'                       => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
		'comida'                      => '<path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>',
		'guia'                        => '<path d="M12 3v3"/><path d="M18.5 13h-13L2 9.5 5.5 6h13L22 9.5Z"/><path d="M12 13v8"/>',
		'transporte-local'            => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
		'servicios-para-alojamientos' => '<circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/>',
		'construccion-y-oficios'      => '<path d="m15 12-8.5 8.5c-.83.83-2.17.83-3 0a2.12 2.12 0 0 1 0-3L12 9"/><path d="M17.64 15 22 10.64"/><path d="m20.91 11.7-1.25-1.25c-.6-.6-.93-1.4-.93-2.25v-.86L16.01 4.6a5.56 5.56 0 0 0-3.94-1.64H9l.92.82A6.18 6.18 0 0 1 12 8.4v1.56l2 2h2.47l2.26 1.91"/>',
		'talleres-y-asesorias'        => '<path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="m7 21 5-5 5 5"/>',
		'productos-locales'           => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>',
		'salida-aloj'                 => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>',
		'salida-exp'                  => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5Z"/>',
		'servicios-para-emprendimientos' => '<rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/><path d="m14 7-4 6"/>',
		'otro'                        => '<circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>',
	);
	$d = isset( $p[ $slug ] ) ? $p[ $slug ] : $p['otro'];
	return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
}

// Filtros: [cl_servicios_filtros]. Zona (lista) y tipo de servicio (botones con ícono).
add_shortcode( 'cl_servicios_filtros', function () {
	$zona = isset( $_GET['zona'] ) ? sanitize_title( wp_unslash( $_GET['zona'] ) ) : '';
	$tipo = isset( $_GET['tipo'] ) ? sanitize_title( wp_unslash( $_GET['tipo'] ) ) : '';
	$nac  = get_term_by( 'slug', 'nacional', 'region' );
	$regs = get_terms( array( 'taxonomy' => 'region', 'hide_empty' => false, 'exclude' => $nac ? array( (int) $nac->term_id ) : array() ) );
	$rubs = get_terms( array( 'taxonomy' => 'rubro', 'hide_empty' => false ) );
	$url  = function ( $t ) use ( $zona ) {
		return esc_url( add_query_arg( array_filter( array( 'zona' => $zona, 'tipo' => $t ) ), get_permalink() ) );
	};
	ob_start();
	?>
	<div class="cl-srv-filtros">
		<form class="cl-srv-zona" method="get" action="<?php echo esc_url( get_permalink() ); ?>">
			<label><span>Zona</span>
				<select name="zona" onchange="this.form.submit()">
					<option value="">Todo el país</option>
					<?php foreach ( (array) $regs as $t ) : ?>
						<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $zona, $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<?php if ( $tipo ) : ?><input type="hidden" name="tipo" value="<?php echo esc_attr( $tipo ); ?>"><?php endif; ?>
			<noscript><button type="submit">Filtrar</button></noscript>
		</form>
		<nav class="cl-srv-tipos" aria-label="Tipo de servicio">
			<a href="<?php echo $url( '' ); ?>" <?php echo $tipo ? '' : 'aria-current="true"'; ?>><?php echo cl_srv_icono( 'todos' ); ?><span>Todos</span></a>
			<?php foreach ( (array) $rubs as $t ) : ?>
				<?php if ( in_array( $t->slug, cl_srv_rubros_turismo(), true ) ) { continue; } ?>
				<?php if ( in_array( $t->slug, cl_srv_rubros_curados(), true ) && ! cl_srv_es_red() ) { continue; } // 1.1.3 ?>
				<a href="<?php echo $url( $t->slug ); ?>" <?php echo $tipo === $t->slug ? 'aria-current="true"' : ''; ?>><?php echo cl_srv_icono( $t->slug ); ?><span><?php echo esc_html( $t->name ); ?></span></a>
			<?php endforeach; ?>
			<?php // 1.1.2: salidas a los listados de turismo (no filtran: llevan a otra página). ?>
			<?php foreach ( array( array( 25999, 'Alojamientos', 'aloj' ), array( 10272, 'Experiencias', 'exp' ) ) as $sal ) : ?>
				<?php $u = get_permalink( $sal[0] ); if ( ! $u ) { continue; } ?>
				<a class="cl-srv-salida" href="<?php echo esc_url( $u ); ?>"><?php echo cl_srv_icono( 'salida-' . $sal[2] ); ?><span><?php echo esc_html( $sal[1] ); ?> →</span></a>
			<?php endforeach; ?>
		</nav>
	</div>
	<style>
	.cl-srv-filtros{display:flex;flex-direction:column;gap:14px;width:100%}
	.cl-srv-zona label{display:flex;flex-direction:column;gap:4px;font-size:var(--cl-texto-s,16px);color:#3d4b49;font-weight:600;max-width:320px}
	.cl-srv-zona select{min-height:44px;border:1px solid #1f4645;border-radius:12px;padding:0 12px;background:#fff;font:inherit;font-weight:400;color:#23302f}
	.cl-srv-tipos{display:flex;flex-wrap:wrap;gap:8px}
	.cl-srv-tipos a{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:0 14px;border:1px solid #c9c2b3;border-radius:999px;background:#fff;color:#1f4645;font-size:var(--cl-texto-s,16px);text-decoration:none;line-height:1.2}
	.cl-srv-tipos a:hover{border-color:#1f4645}
	.cl-srv-tipos a[aria-current]{background:#1f4645;border-color:#1f4645;color:#fff}
	.cl-srv-tipos a.cl-srv-salida{border-style:dashed;border-color:#9a6055;color:#9a6055;background:transparent}
	.cl-srv-tipos a.cl-srv-salida:hover{border-style:solid}
	@media (max-width:767px){.cl-srv-tipos{flex-wrap:nowrap;overflow-x:auto;margin:0 -16px;padding:0 16px 4px;scrollbar-width:none}.cl-srv-tipos a{flex:0 0 auto}.cl-srv-zona label{max-width:none}}
	</style>
	<?php
	return ob_get_clean();
} );

// ---------- Ficha ----------

// Ficha compacta que solo se muestra a la red: para el público no existe.
add_action( 'template_redirect', function () {
	if ( ! is_singular( 'emprendimientos' ) ) {
		return;
	}
	$id = get_queried_object_id();
	if ( cl_es_servicio( $id ) && ! cl_srv_es_publico( $id ) && ! cl_srv_es_red() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
} );

// Plantilla compacta: la de Bricks titulada «Single Servicio».
function cl_srv_plantilla_id() {
	static $id = null;
	if ( null === $id ) {
		$t  = get_posts( array( 'post_type' => 'bricks_template', 'post_status' => 'publish', 'title' => 'Single Servicio', 'numberposts' => 1, 'fields' => 'ids' ) );
		$id = $t ? (int) $t[0] : 0;
	}
	return $id;
}

// 1.4.1: la plantilla «Single Servicio» tenía IDs de elementos de 5 y 7 letras (Bricks pide 6) y por eso no se
// podía editar por MCP. Una sola vez se pasan a 6, con los mismos nombres que ya tiene el staging, y se guarda el
// árbol anterior en la meta _clp_respaldo_ids_141 de la plantilla. No toca nada más (el CSS no usa esos IDs).
// Corre en wp-admin con un administrador: Bricks solo deja guardar el contenido de una plantilla a quien puede
// usar el constructor.
add_action( 'admin_init', function () {
	if ( get_option( 'clp_srv_ids_141' ) || ! defined( 'BRICKS_DB_PAGE_CONTENT' ) || ! current_user_can( 'manage_options' ) || wp_doing_ajax() ) {
		return;
	}
	$tid = cl_srv_plantilla_id();
	$els = $tid ? get_post_meta( $tid, BRICKS_DB_PAGE_CONTENT, true ) : array();
	if ( ! is_array( $els ) || ! $els ) {
		update_option( 'clp_srv_ids_141', 'sin-plantilla', false );
		return;
	}
	$fijos = array( 'sscab' => 'sscab0', 'ssimg' => 'ssimg0', 'sstx' => 'sstx00', 'sscont2' => 'sscnt2', 'sswa' => 'sswa00', 'ssig' => 'ssig00', 'ssweb' => 'ssweb0', 'sslug' => 'sslug0', 'ssmapsc' => 'ssmaps', 'ssllegar' => 'sslleg', 'ssfb' => 'ssfb00', 'ssizq' => 'ssizq0' );
	$usados = array();
	foreach ( $els as $e ) {
		$usados[ (string) $e['id'] ] = true;
	}
	$mapa = array();
	foreach ( $els as $e ) {
		$viejo = (string) $e['id'];
		if ( 6 === strlen( $viejo ) ) {
			continue;
		}
		$nuevo = isset( $fijos[ $viejo ] ) ? $fijos[ $viejo ] : substr( str_pad( $viejo, 6, '0' ), 0, 6 );
		for ( $i = 1; isset( $usados[ $nuevo ] ) && $i < 100; $i++ ) {
			$nuevo = substr( $viejo, 0, 4 ) . str_pad( (string) $i, 2, '0', STR_PAD_LEFT );
		}
		$mapa[ $viejo ] = $nuevo;
		$usados[ $nuevo ] = true;
	}
	if ( $mapa ) {
		update_post_meta( $tid, '_clp_respaldo_ids_141', $els );
		$f = function ( $x ) use ( $mapa ) {
			return isset( $mapa[ (string) $x ] ) ? $mapa[ (string) $x ] : $x;
		};
		foreach ( $els as &$e ) {
			$e['id'] = $f( $e['id'] );
			if ( ! empty( $e['parent'] ) ) {
				$e['parent'] = $f( $e['parent'] );
			}
			if ( ! empty( $e['children'] ) && is_array( $e['children'] ) ) {
				$e['children'] = array_map( $f, $e['children'] );
			}
		}
		unset( $e );
		update_post_meta( $tid, BRICKS_DB_PAGE_CONTENT, $els );
		wp_cache_delete( $tid, 'post_meta' );
		$guardado = get_post_meta( $tid, BRICKS_DB_PAGE_CONTENT, true );
		if ( ! is_array( $guardado ) || array_column( $guardado, 'id' ) !== array_column( $els, 'id' ) ) {
			return; // No se pudo guardar: se vuelve a intentar en la próxima visita a wp-admin.
		}
	}
	update_option( 'clp_srv_ids_141', $mapa ? count( $mapa ) . ' IDs' : 'nada', false );
}, 40 );

add_filter( 'bricks/active_templates', function ( $active, $post_id, $content_type ) {
	if ( ! is_singular( 'emprendimientos' ) || ! cl_es_servicio( get_queried_object_id() ) || ! cl_srv_plantilla_id() ) {
		return $active;
	}
	$active['content'] = cl_srv_plantilla_id();
	// La ficha compacta no tiene foto grande: va la cabecera común, no la transparente.
	$cab = get_posts( array( 'post_type' => 'bricks_template', 'post_status' => 'publish', 'title' => 'Cabecera', 'numberposts' => 1, 'fields' => 'ids' ) );
	if ( $cab ) {
		$active['header'] = (int) $cab[0];
	}
	return $active;
}, 10, 3 );

// ---------- Panel ----------

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'cl_panel_es_pagina' ) || ! is_page() || ! cl_panel_es_pagina( get_queried_object_id() ) ) {
		return;
	}
	$id = cl_panel_emp_id();
	if ( ! $id ) {
		return;
	}
	$ids_turismo = array();
	foreach ( cl_srv_rubros_turismo() as $s ) {
		$t = get_term_by( 'slug', $s, 'rubro' );
		if ( $t ) {
			$ids_turismo[] = (string) $t->term_id;
		}
	}
	$rev     = ( ! function_exists( 'cl_sin_revision' ) || ! cl_sin_revision() ) && 'publish' === get_post_status( $id ) ? 1 : 0;
	$en_srv  = cl_srv_tiene_rubro_servicio( $id ) ? 1 : 0;
	$zona    = cl_srv_pide_zona_por_rubro( $id ) ? 1 : 0; // 1.4.3
	$fuera   = cl_srv_pregunta_fuera( $id ) ? 1 : 0; // 1.4.7
	$compact = cl_es_servicio( $id ) ? 1 : 0;
	$comida  = cl_srv_es_comida( $id ) ? 1 : 0;
	// 1.1.4: el admin ve los rubros curados en «¿Qué ofrecés?».
	$curados = array();
	if ( current_user_can( 'manage_options' ) ) {
		foreach ( cl_srv_rubros_curados() as $slug ) {
			$t = get_term_by( 'slug', $slug, 'rubro' );
			if ( $t ) {
				$curados[] = array( 'id' => (string) $t->term_id, 'nombre' => $t->name, 'marcado' => has_term( (int) $t->term_id, 'rubro', $id ) );
			}
		}
	}
	?>
<script>
(function(){
	var EN = <?php echo (int) $en_srv; ?>, ZR = <?php echo (int) $zona; ?>, FU = <?php echo (int) $fuera; ?>, ZO = ZR, CO = <?php echo (int) $compact; ?>, C = <?php echo (int) $comida; ?>;
	var TUR = <?php echo wp_json_encode( $ids_turismo ); ?>, REV = <?php echo (int) $rev; ?>;
	function g(id){ var el = document.querySelector('form.brxe-form [name="form-field-' + id + '"], form.brxe-form [name="form-field-' + id + '[]"], form.brxe-form [data-cl="' + id + '"]'); return el && el.closest('.form-group'); }
	function ver(id, on){ var x = g(id); if (x) { x.style.display = on ? '' : 'none'; } }
	// Ubicación: zona para quien da un servicio fuera de su lugar (1.4.3: no para Comida junto a un alojamiento).
	// 1.4.7: a quien no se la pide el rubro, se le pregunta «¿También trabajás fuera de tu lugar?» (clsfue);
	// con «Sí» aparece la zona.
	var fue = document.querySelectorAll('form.brxe-form [name^="form-field-clsfue"]');
	var alc = document.querySelectorAll('form.brxe-form [name^="form-field-clsalc"]');
	function km(){ var v = ''; [].forEach.call(alc, function(r){ if (r.checked) { v = r.value; } }); ver('clskm', ZO && v === 'Hasta cierta distancia'); }
	function zona(){
		var si = false; [].forEach.call(fue, function(r){ if (r.checked && r.value === 'Sí') { si = true; } });
		ZO = ZR || (FU && si);
		ver('clsfue', FU);
		['clhsrv','clsalc','clsnot'].forEach(function(id){ ver(id, ZO); });
		km();
	}
	[].forEach.call(alc, function(r){ r.addEventListener('change', km); });
	[].forEach.call(fue, function(r){ r.addEventListener('change', zona); });
	zona();
	// Aviso de cambio de nombre: solo si hay revisión y la ficha está publicada.
	ver('clavis', REV);
	// Ficha compacta: sin «Quiénes somos», video ni los datos de visita; descripción corta.
	if (CO) {
		// 1.4.0: los campos de «Otros datos» ya no hacen falta (ese paso no está en la ficha compacta); clhred
		// también es el título del directorio en Contacto y no se tiene que ocultar.
		['clhqui','clquie','clvide','clhvid'].forEach(function(id){ ver(id, false); });
		var hd = g('clhdes');
		if (hd) {
			hd.innerHTML = '<p style="font-size:15px;line-height:1.5;color:#3d4b49;background:#fbfaf6;border:1px solid #e0dacd;border-radius:12px;padding:10px 14px;margin:0">Alcanza con <strong>dos o tres oraciones</strong>: qué hacés, dónde y cómo trabajás. La primera es la que se ve en tu tarjeta. Ej.: <em>«Hago viandas y picnics con verduras de la huerta. Entrego en Aiguá y Villa Serrana con un día de aviso.»</em></p>';
		}
		// Ubicación: el lugar fijo (mapa y dirección) se pliega en includes/fichas-simples.php (1.4.0).
		var ldi = document.querySelector('form.brxe-form [name="form-field-cldire"]');
		ldi = ldi && ldi.closest('.form-group'); ldi = ldi && ldi.querySelector('label');
		if (ldi) { ldi.firstChild.textContent = 'Dirección del local, puesto o taller'; }
		var ld = document.querySelector('form.brxe-form [name="form-field-cldesc"]');
		ld = ld && ld.closest('.form-group'); ld = ld && ld.querySelector('label');
		if (ld) { ld.firstChild.textContent = 'Descripción de tu servicio'; }
	}
	// Contacto: visibilidad y teléfono solo con ficha compacta.
	ver('clhsvc', CO); ver('cltpub', CO); ver('clspub', CO && !C);
	// Qué ofrecés: «ficha completa» solo si no marcó Alojamiento ni Actividades.
	// 1.1.4: rubros curados, solo para el admin (antes de «Otro»).
	var CUR = <?php echo wp_json_encode( $curados ); ?>;
	(function(){
		var otro = document.querySelector('form.brxe-form input[name="form-field-clrubr[]"][value="213"]');
		var li = otro && otro.closest('li');
		if (!li) { return; }
		CUR.forEach(function(c){
			if (document.querySelector('form.brxe-form input[name="form-field-clrubr[]"][value="' + c.id + '"]')) { return; }
			var n = li.cloneNode(true), inp = n.querySelector('input'), lab = n.querySelector('label');
			inp.value = c.id; inp.checked = !!c.marcado; inp.id = (inp.id || 'clrubr') + '-cur' + c.id;
			if (lab) { lab.setAttribute('for', inp.id); lab.textContent = c.nombre + ' (curado, solo admin)'; }
			li.parentNode.insertBefore(n, li);
		});
	})();
	var cajas = document.querySelectorAll('form.brxe-form input[name="form-field-clrubr[]"]');
	if (cajas.length) {
		var f = function(){
			var sel = [].filter.call(cajas, function(c){ return c.checked; }).map(function(c){ return c.value; });
			var on = sel.length && !sel.some(function(v){ return TUR.indexOf(v) > -1; });
			ver('clhfco', on); ver('clfcom', on);
			// 1.1.1: con Alojamiento o Actividades la ficha es siempre completa; se avisa en lugar de esconder sin más.
			var ho = g('clhfco');
			if (ho) {
				var nota = document.getElementById('cl-fco-nota');
				if (!nota) {
					nota = document.createElement('p');
					nota.id = 'cl-fco-nota';
					nota.style.cssText = 'font-size:15px;line-height:1.5;color:#3d4b49;margin:0 0 20px';
					nota.textContent = 'Con Alojamiento o Actividades y experiencias tu ficha es completa. Si los desmarcás, podés elegir la ficha compacta.';
					ho.parentNode.insertBefore(nota, ho);
				}
				nota.style.display = (sel.length && !on) ? '' : 'none';
			}
			// Temas: no se muestran en la ficha compacta.
			var fc = document.querySelector('form.brxe-form [name^="form-field-clfcom"]:checked');
			var comp = on && (!fc || fc.value === 'No');
			var tg = g('cltags'); var dt = tg && tg.closest('details');
			if (dt) { dt.style.display = comp ? 'none' : ''; }
		};
		[].forEach.call(cajas, function(c){ c.addEventListener('change', f); });
		[].forEach.call(document.querySelectorAll('form.brxe-form [name^="form-field-clfcom"]'), function(r){ r.addEventListener('change', f); });
		f();
	}
})();
</script>
	<?php
}, 30 );

// ---------- Ventana de servicio (popup de Bricks «Servicio (ventana)», con carga por AJAX) ----------

function cl_srv_ventana_id() {
	static $id = null;
	if ( null === $id ) {
		$t  = get_posts( array( 'post_type' => 'bricks_template', 'post_status' => 'publish', 'title' => 'Servicio (ventana)', 'numberposts' => 1, 'fields' => 'ids' ) );
		$id = $t ? (int) $t[0] : 0;
	}
	return $id;
}

// Las tarjetas con data-srv-ventana="1" abren la ventana en vez de ir a la ficha.
// Sin JavaScript (o si algo falla) el enlace sigue llevando a la ficha compacta.
add_action( 'wp_footer', function () {
	$pop = cl_srv_ventana_id();
	if ( ! $pop || is_admin() ) {
		return;
	}
	?>
<script>
(function(){
	var POP = <?php echo (int) $pop; ?>;
	document.addEventListener('click', function(e){
		var a = e.target.closest('a[data-srv-ventana="1"][data-srv-id]');
		if (!a || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) { return; }
		var el = document.querySelector('.brx-popup[data-popup-id="' + POP + '"]');
		if (!el || typeof bricksOpenPopup !== 'function') { return; }
		e.preventDefault();
		bricksOpenPopup(el, 0, { popupContextId: a.dataset.srvId, popupContextType: 'post' });
	});
	// 1.1.6: la imagen extra llega por AJAX; Bricks no le arma el lightbox. Se arma cuando aparece.
	var pop = document.querySelector('.brx-popup[data-popup-id="' + POP + '"]');
	if (pop && window.MutationObserver) {
		new MutationObserver(function(){
			// 1.4.0: puede haber más de una (imagen extra y fotos del trabajo): se marcan todas y se arma una vez.
			var ls = pop.querySelectorAll('.cl-srv-ventana .bricks-lightbox:not([data-cl-pswp])');
			if (!ls.length || !window.bricksPhotoswipeFn || typeof bricksPhotoswipeFn.run !== 'function') { return; }
			[].forEach.call(ls, function(l){ l.setAttribute('data-cl-pswp', '1'); });
			bricksPhotoswipeFn.run();
		}).observe(pop, { childList: true, subtree: true });
		// 1.6.6: descripción larga → unas 8 líneas y «Leer más». Solo si sobra texto (3 líneas o más).
		// Se mide con la ventana visible (oculta mide 0); por eso se mira al cambiar el contenido y al abrir.
		var recortar = function(){
			[].forEach.call(pop.querySelectorAll('.cl-srv-ventana #brxe-pvdesc:not([data-cl-mas])'), function(d){
				if (!d.offsetHeight) { return; }
				d.setAttribute('data-cl-mas', '1');
				var lh = parseFloat(getComputedStyle(d).lineHeight) || 26, max = Math.round(lh * 8);
				if (d.scrollHeight <= max + lh * 3) { return; }
				d.classList.add('cl-recorte');
				d.style.setProperty('--cl-recorte', max + 'px');
				var b = document.createElement('button');
				b.type = 'button';
				b.className = 'cl-leer-mas';
				b.textContent = 'Leer más';
				b.setAttribute('aria-expanded', 'false');
				b.addEventListener('click', function(){
					var ab = d.classList.toggle('cl-recorte--abierto');
					b.textContent = ab ? 'Leer menos' : 'Leer más';
					b.setAttribute('aria-expanded', ab ? 'true' : 'false');
				});
				d.parentNode.insertBefore(b, d.nextSibling);
			});
		};
		new MutationObserver(function(){ setTimeout(recortar, 60); }).observe(pop, { childList: true, subtree: true, attributes: true, attributeFilter: ['class'] });
		document.addEventListener('bricks/popup/open', function(){ setTimeout(recortar, 120); });
	}
})();
</script>
<style>
.cl-srv-mapa iframe{display:block;width:100%!important;height:180px!important;border:0;border-radius:12px}
.brx-popup:has(.cl-srv-ventana){z-index:100000!important}
.pswp{z-index:100010!important}
.cl-srv-ventana .cl-recorte:not(.cl-recorte--abierto){max-height:var(--cl-recorte);overflow:hidden;-webkit-mask-image:linear-gradient(#000 65%,transparent);mask-image:linear-gradient(#000 65%,transparent)}
.cl-srv-ventana .cl-leer-mas{align-self:flex-start;background:none;border:0;padding:4px 0;margin-top:-6px;color:#1f4645;font-weight:600;font-size:var(--cl-texto-m);text-decoration:underline;text-underline-offset:3px;cursor:pointer}
.brx-popup:has(.cl-srv-ventana) .brx-popup-content{width:880px;max-width:calc(100vw - 32px);max-height:88vh;overflow-y:auto;padding:0;border-radius:18px;background:#fff}
@media (max-width:767px){
	.brx-popup:has(.cl-srv-ventana){align-items:flex-end!important;justify-content:flex-end!important;padding:0!important}
	.brx-popup:has(.cl-srv-ventana) .brx-popup-content{width:100%;max-width:100%;max-height:82vh;border-radius:18px 18px 0 0}
	/* 1.6.6: con la ventana abierta, el botón de cookies tapaba el WhatsApp de la barra fija del pie. */
	body:has(.brx-popup:not(.hide) .cl-srv-ventana) .cky-btn-revisit-wrapper{display:none!important}
}
</style>
	<?php
}, 40 );
