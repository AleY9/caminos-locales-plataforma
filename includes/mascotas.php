<?php
/**
 * Mascotas (1.6.0).
 *
 * En cada alojamiento y en cada experiencia, por separado (un emprendimiento puede aceptar perros en la
 * cabaña y no en el sendero):
 * - mascotas: Sí / No / A consultar (sin responder = no se muestra nada);
 * - mascotas_aclaracion: texto corto opcional («Con correa por el ganado», «Costo extra de limpieza»);
 * - animales_en_el_lugar: texto corto opcional («Dos perros de la casa, vacas y caballos»). Sirve a quien
 *   va con su perro, a quien tiene alergia o miedo. Se muestra aunque no haya respondido lo de mascotas.
 *
 * Panel: alojamiento, paso «Cómo es» (clmasc, clmasa, clanim; modulos/panel-alojamientos.php);
 *        experiencia, paso «Datos» (clevma, clevmn, clevan; modulos/panel-eventos.php).
 * Ficha (Bricks): [cl_mascotas] y, para la condición del bloque, {echo:cl_mascotas_hay}.
 * Hero (1.6.0): {echo:cl_mascotas_corto} → «Acepta mascotas» / «Mascotas a consultar» (con «No», vacío: no va arriba).
 * Filtro: las fichas con «Sí» llevan el término «Mascotas» (slug mascotas) de la taxonomía «Especial para»,
 * así aparece como opción en el filtro de Bricks. Lo pone y lo saca el sistema (no se elige en el panel).
 * Orden del filtro: meta de término cl_orden (familias 1, grupos 2, parejas 3, mascotas 9); en Bricks, el filtro
 * ordena por «meta_value_num» con la clave cl_orden, así Mascotas queda última.
 */

defined( 'ABSPATH' ) || exit;

// Valores que se guardan (los mismos en alojamientos y experiencias).
function cl_mascotas_opciones() {
	return array( 'Sí', 'No', 'A consultar' );
}

// ---------- Campos ACF ----------

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_cl_mascotas',
		'title'    => 'Mascotas',
		'fields'   => array(
			array(
				'key'          => 'field_cl_mascotas',
				'name'         => 'mascotas',
				'label'        => '¿Se aceptan mascotas?',
				'type'         => 'radio',
				'choices'      => array( 'Sí' => 'Sí', 'No' => 'No', 'A consultar' => 'A consultar' ),
				'allow_null'   => 1,
				'layout'       => 'horizontal',
				'instructions' => 'Sin responder: la ficha no dice nada.',
			),
			array(
				'key'       => 'field_cl_mascotas_aclaracion',
				'name'      => 'mascotas_aclaracion',
				'label'     => 'Aclaración sobre mascotas',
				'type'      => 'text',
				'maxlength' => 150,
			),
			array(
				'key'       => 'field_cl_animales_en_el_lugar',
				'name'      => 'animales_en_el_lugar',
				'label'     => 'Animales que hay en el lugar',
				'type'      => 'text',
				'maxlength' => 150,
			),
		),
		'location' => array(
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'alojamiento' ) ),
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'evento' ) ),
		),
		'position' => 'normal',
		'menu_order' => 50,
	) );
} );

// ---------- Lectura ----------

// array( 'estado' => 'Sí'|'No'|'A consultar'|'', 'aclaracion' => '', 'animales' => '' )
function cl_mascotas_datos( $post_id = 0 ) {
	$id = absint( $post_id ) ? absint( $post_id ) : get_the_ID();
	if ( ! $id || ! in_array( get_post_type( $id ), array( 'alojamiento', 'evento' ), true ) ) {
		return array( 'estado' => '', 'aclaracion' => '', 'animales' => '' );
	}
	$estado = (string) get_post_meta( $id, 'mascotas', true );
	return array(
		'estado'     => in_array( $estado, cl_mascotas_opciones(), true ) ? $estado : '',
		'aclaracion' => trim( (string) get_post_meta( $id, 'mascotas_aclaracion', true ) ),
		'animales'   => trim( (string) get_post_meta( $id, 'animales_en_el_lugar', true ) ),
	);
}

// {echo:cl_mascotas_hay} → "1" si hay algo para mostrar, "" si no (condición del bloque en Bricks).
function cl_mascotas_hay( $post_id = 0 ) {
	$d = cl_mascotas_datos( $post_id );
	return ( '' !== $d['estado'] || '' !== $d['animales'] ) ? '1' : '';
}

add_filter( 'bricks/code/echo_function_names', function ( $names ) {
	return array_merge( (array) $names, array( 'cl_mascotas_hay' ) );
} );

// Frase principal según el tipo de ficha.
function cl_mascotas_frase( $estado, $tipo ) {
	$frases = array(
		'alojamiento' => array( 'Sí' => 'Se aceptan mascotas', 'No' => 'No se aceptan mascotas', 'A consultar' => 'Mascotas: a consultar' ),
		'evento'      => array( 'Sí' => 'Se puede ir con mascotas', 'No' => 'No se puede ir con mascotas', 'A consultar' => 'Mascotas: a consultar' ),
	);
	return $frases[ $tipo ][ $estado ] ?? '';
}

// {echo:cl_mascotas_corto} → texto corto para el hero. Con «No» o sin responder: vacío.
function cl_mascotas_corto( $post_id = 0 ) {
	$d = cl_mascotas_datos( $post_id );
	if ( 'Sí' === $d['estado'] ) {
		return 'evento' === get_post_type( absint( $post_id ) ? absint( $post_id ) : get_the_ID() ) ? 'Se puede ir con mascotas' : 'Acepta mascotas';
	}
	return 'A consultar' === $d['estado'] ? 'Mascotas a consultar' : '';
}

add_filter( 'bricks/code/echo_function_names', function ( $names ) {
	return array_merge( (array) $names, array( 'cl_mascotas_corto' ) );
} );

// ---------- Filtro: término «Con mascotas» en «Especial para» ----------

function cl_mascotas_termino_id() {
	if ( ! taxonomy_exists( 'especial' ) ) {
		return 0;
	}
	$t = term_exists( 'mascotas', 'especial' );
	if ( ! $t ) {
		$t = wp_insert_term( 'Mascotas', 'especial', array( 'slug' => 'mascotas' ) );
	}
	return is_wp_error( $t ) || ! $t ? 0 : (int) $t['term_id'];
}

// Pone o saca el término según el campo (solo «Sí»).
function cl_mascotas_sync( $id ) {
	static $en_curso = false;
	$id = (int) $id;
	if ( $en_curso || ! in_array( get_post_type( $id ), array( 'alojamiento', 'evento' ), true ) ) {
		return;
	}
	$term = cl_mascotas_termino_id();
	if ( ! $term ) {
		return;
	}
	$en_curso = true;
	$tiene    = has_term( $term, 'especial', $id );
	$debe     = 'Sí' === get_post_meta( $id, 'mascotas', true );
	if ( $debe && ! $tiene ) {
		wp_set_object_terms( $id, array( $term ), 'especial', true );
	} elseif ( ! $debe && $tiene ) {
		wp_remove_object_terms( $id, array( $term ), 'especial' );
	}
	$en_curso = false;
}

add_action( 'updated_post_meta', 'cl_mascotas_sync_meta', 10, 3 );
add_action( 'added_post_meta', 'cl_mascotas_sync_meta', 10, 3 );
add_action( 'deleted_post_meta', 'cl_mascotas_sync_meta', 10, 3 );
function cl_mascotas_sync_meta( $mid, $id, $key ) {
	if ( 'mascotas' === $key ) {
		cl_mascotas_sync( $id );
	}
}
// El panel guarda «Especial para» reemplazando los términos: se vuelve a poner si corresponde.
add_action( 'set_object_terms', function ( $id, $terms, $tt_ids, $taxonomy ) {
	if ( 'especial' === $taxonomy ) {
		cl_mascotas_sync( $id );
	}
}, 10, 4 );

// Una vez por versión: todas las fichas.
add_action( 'init', function () {
	if ( get_option( 'cl_mascotas_sync' ) === CLP_VERSION . '.2' || ! taxonomy_exists( 'especial' ) ) {
		return;
	}
	$term = cl_mascotas_termino_id();
	if ( $term ) {
		wp_update_term( $term, 'especial', array( 'name' => 'Mascotas' ) ); // antes «Con mascotas» (staging)
	}
	foreach ( array( 'familias' => 1, 'ninos' => 2, 'grupos' => 3, 'parejas' => 4, 'mascotas' => 9 ) as $slug => $orden ) {
		$t = get_term_by( 'slug', $slug, 'especial' );
		if ( $t ) {
			update_term_meta( $t->term_id, 'cl_orden', $orden );
		}
	}
	foreach ( get_posts( array( 'post_type' => array( 'alojamiento', 'evento' ), 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) ) as $id ) {
		cl_mascotas_sync( $id );
	}
	update_option( 'cl_mascotas_sync', CLP_VERSION . '.2', false );
}, 30 );

// ---------- Ficha: [cl_mascotas] ----------

add_shortcode( 'cl_mascotas', function () {
	$id = get_the_ID();
	$d  = cl_mascotas_datos( $id );
	if ( '' === $d['estado'] && '' === $d['animales'] ) {
		return '';
	}
	// Huella (SVG propio, color del texto).
	$huella = '<svg class="cl-mascotas__icono" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><g fill="currentColor"><ellipse cx="6" cy="9.5" rx="2.2" ry="2.8"/><ellipse cx="10" cy="5.5" rx="2.2" ry="2.9"/><ellipse cx="14" cy="5.5" rx="2.2" ry="2.9"/><ellipse cx="18" cy="9.5" rx="2.2" ry="2.8"/><path d="M12 11c-3 0-6 4.2-6 6.6 0 1.6 1.2 2.4 2.7 2.4 1.3 0 2.1-.6 3.3-.6s2 .6 3.3.6c1.5 0 2.7-.8 2.7-2.4C18 15.2 15 11 12 11z"/></g></svg>';
	$h  = '<div class="cl-mascotas">';
	if ( '' !== $d['estado'] ) {
		$clase = array( 'Sí' => 'si', 'No' => 'no', 'A consultar' => 'consultar' )[ $d['estado'] ];
		$h    .= '<p class="cl-mascotas__estado cl-mascotas--' . $clase . '">' . $huella . '<strong>' . esc_html( cl_mascotas_frase( $d['estado'], get_post_type( $id ) ) ) . '</strong></p>';
		if ( '' !== $d['aclaracion'] ) {
			$h .= '<p class="cl-mascotas__aclaracion">' . esc_html( $d['aclaracion'] ) . '</p>';
		}
	}
	if ( '' !== $d['animales'] ) {
		$h .= '<p class="cl-mascotas__animales">' . ( '' === $d['estado'] ? $huella : '' ) . '<span><strong>En el lugar hay:</strong> ' . esc_html( $d['animales'] ) . '</span></p>';
	}
	$h .= '</div>';
	static $css = false;
	if ( ! $css ) {
		$css = true;
		$h  .= '<style>.cl-mascotas{display:flex;flex-direction:column;gap:6px}.cl-mascotas p{margin:0;line-height:1.45}'
			. '.cl-mascotas__estado,.cl-mascotas__animales{display:flex;align-items:flex-start;gap:8px}'
			. '.cl-mascotas__icono{flex-shrink:0;color:#1f4645;margin-top:1px}'
			. '.cl-mascotas__aclaracion{padding-left:30px}.cl-mascotas__estado+.cl-mascotas__aclaracion+.cl-mascotas__animales,'
			. '.cl-mascotas__estado+.cl-mascotas__animales{padding-left:30px}</style>';
	}
	return $h;
} );

// 1.6.6: el ejemplo de «Aclaración sobre mascotas» cambia según la respuesta (la aclaración se ve siempre).
// Alojamiento: clmasc → clmasa · Experiencia: clevma → clevmn. Solo en las páginas con esos formularios.
add_action( 'wp_footer', function () {
	if ( is_admin() || ! is_user_logged_in() ) {
		return;
	}
	?>
<script>
(function(){
	var PARES = [['clmasc', 'clmasa'], ['clevma', 'clevmn']];
	var EJ = { si: 'Ej: Perros con correa · Hasta 2 mascotas', no: 'Ej: Por el ganado · Perros de asistencia sí' };
	PARES.forEach(function(p){
		var radios = document.querySelectorAll('form.brxe-form [name^="form-field-' + p[0] + '"]');
		var campo = document.querySelector('form.brxe-form [name="form-field-' + p[1] + '"]');
		if (!radios.length || !campo) { return; }
		var poner = function(){
			var v = '';
			[].forEach.call(radios, function(r){ if (r.checked) { v = r.value; } });
			campo.placeholder = v === 'No' ? EJ.no : EJ.si;
		};
		[].forEach.call(radios, function(r){ r.addEventListener('change', poner); });
		poner();
	});
})();
</script>
	<?php
}, 40 );
