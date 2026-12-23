<?php
/**
 * Novedades del panel (1.6.1; 1.6.2: chip lleno y recuadro verde en la pregunta).
 *
 * Marca con un chip «Nuevo» lo que se suma al panel, para que quien ya lo usaba lo note sin recibir emails.
 * - Se ve hasta que la persona hace clic en el elemento (queda guardado en su usuario: meta _cl_novedades_vistas),
 *   o solo, a los 30 días de la fecha de la novedad.
 * - Solo para quien se registró antes de esa fecha: para quien llega después, todo es nuevo.
 *
 * Dónde se marca:
 * 1) En Bricks (primera opción): atributo data-novedad="clave" en cualquier elemento del panel (tarjeta,
 *    botón, título). El plugin le agrega el chip y el borde.
 * 2) Campos de un formulario de Bricks (no admiten atributos ni elementos con condición): se listan en
 *    'campos' de cl_novedades() y el chip va al lado del título de la pregunta.
 * 3) Lista de «Ver cómo queda»: cuarto valor de la sugerencia en cl_aloj_chequeo() / cl_ev_chequeo()
 *    y cl_novedad_chip( $clave ) al dibujarla.
 *
 * Sumar una novedad: una línea en cl_novedades() y, si hace falta, el atributo en Bricks.
 */

defined( 'ABSPATH' ) || exit;

// clave => fecha (Y-m-d) y campos de formularios de Bricks donde va el chip.
function cl_novedades() {
	return array(
		'mascotas' => array(
			'fecha'  => '2026-12-07',
			'campos' => array( 'clmasc', 'clevma' ),
		),
		'ninos'    => array( // 1.6.2: «Niños y niñas» en «¿Para quién está pensada especialmente?» (experiencias)
			'fecha'  => '2026-12-07',
			'campos' => array( 'clevep' ),
		),
		'video-nota' => array( // 1.6.19: el campo de video acepta notas (Presentación)
			'fecha'  => '2026-12-22',
			'campos' => array( 'clvide' ),
		),
		'conviene-saber' => array( // 1.6.20: tres preguntas nuevas en experiencias
			'fecha'  => '2026-12-23',
			'campos' => array( 'clevqp' ),
		),
	);
}

function cl_novedades_dias() {
	return 30;
}

// ¿Se le muestra esta novedad al usuario actual?
function cl_novedad_activa( $clave ) {
	$lista = cl_novedades();
	if ( ! isset( $lista[ $clave ] ) || ! is_user_logged_in() ) {
		return false;
	}
	$desde = strtotime( $lista[ $clave ]['fecha'] . ' 00:00:00' );
	if ( ! $desde || time() > $desde + cl_novedades_dias() * DAY_IN_SECONDS ) {
		return false;
	}
	$user = wp_get_current_user();
	if ( strtotime( $user->user_registered ) >= $desde ) {
		return false;
	}
	$vistas = get_user_meta( $user->ID, '_cl_novedades_vistas', true );
	return ! ( is_array( $vistas ) && in_array( $clave, $vistas, true ) );
}

// Claves activas para el usuario actual.
function cl_novedades_activas() {
	$activas = array();
	foreach ( array_keys( cl_novedades() ) as $clave ) {
		if ( cl_novedad_activa( $clave ) ) {
			$activas[] = $clave;
		}
	}
	return $activas;
}

// Para Bricks: {echo:cl_novedad('mascotas')} da «1» si se muestra (sirve como condición).
function cl_novedad( $clave = '' ) {
	return cl_novedad_activa( (string) $clave ) ? '1' : '';
}

// Chip para listas que arma el plugin («Ver cómo queda»).
function cl_novedad_chip( $clave ) {
	if ( '' === (string) $clave || ! cl_novedad_activa( $clave ) ) {
		return '';
	}
	return ' <span class="cl-nuevo" data-novedad-chip="' . esc_attr( $clave ) . '">Nuevo</span>';
}

add_action( 'wp_ajax_cl_novedad_vista', function () {
	if ( ! check_ajax_referer( 'cl_novedad_vista', 'nonce', false ) ) {
		wp_send_json( array( 'ok' => false ) );
	}
	$clave = isset( $_POST['clave'] ) ? sanitize_key( wp_unslash( $_POST['clave'] ) ) : '';
	if ( ! isset( cl_novedades()[ $clave ] ) ) {
		wp_send_json( array( 'ok' => false ) );
	}
	$uid    = get_current_user_id();
	$vistas = get_user_meta( $uid, '_cl_novedades_vistas', true );
	$vistas = is_array( $vistas ) ? $vistas : array();
	if ( ! in_array( $clave, $vistas, true ) ) {
		$vistas[] = $clave;
		update_user_meta( $uid, '_cl_novedades_vistas', $vistas );
	}
	wp_send_json( array( 'ok' => true ) );
} );

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'cl_panel_es_pagina' ) || ! is_page() || ! cl_panel_es_pagina( get_queried_object_id() ) ) {
		return;
	}
	$activas = cl_novedades_activas();
	if ( ! $activas ) {
		return;
	}
	$datos = array();
	foreach ( $activas as $clave ) {
		$datos[ $clave ] = cl_novedades()[ $clave ]['campos'] ?? array();
	}
	?>
<style>
.cl-nuevo{display:inline-block;margin-left:8px;padding:2px 10px;border-radius:999px;background:#1f4645;color:#fff;font-size:12px;font-weight:700;line-height:1.6;letter-spacing:.02em;vertical-align:middle;font-family:inherit}
.form-group.cl-nov-on{background:#e6efe2;border-left:4px solid #6f9a5b;border-radius:0;padding:12px 14px}
[data-novedad].cl-nov-on{box-shadow:0 0 0 2px #6f9a5b}
</style>
<script>
(function(){
	var nov = <?php echo wp_json_encode( $datos ); ?>;
	var ajax = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
	var nonce = <?php echo wp_json_encode( wp_create_nonce( 'cl_novedad_vista' ) ); ?>;
	var hechas = {};
	function chip(clave){
		var s = document.createElement('span');
		s.className = 'cl-nuevo'; s.setAttribute('data-novedad-chip', clave); s.textContent = 'Nuevo';
		return s;
	}
	function vista(clave){
		if (hechas[clave]) { return; }
		hechas[clave] = true;
		[].forEach.call(document.querySelectorAll('[data-novedad-chip="' + clave + '"]'), function(c){ c.remove(); });
		[].forEach.call(document.querySelectorAll('[data-novedad="' + clave + '"],[data-novedad-grupo="' + clave + '"]'), function(e){ e.classList.remove('cl-nov-on'); });
		var fd = new FormData();
		fd.append('action', 'cl_novedad_vista'); fd.append('nonce', nonce); fd.append('clave', clave);
		try { navigator.sendBeacon ? navigator.sendBeacon(ajax, fd) : fetch(ajax, { method: 'POST', body: fd, credentials: 'same-origin' }); } catch (e) {}
	}
	Object.keys(nov).forEach(function(clave){
		// 1) Elementos marcados en Bricks.
		[].forEach.call(document.querySelectorAll('[data-novedad="' + clave + '"]'), function(e){
			e.classList.add('cl-nov-on');
			if (!e.querySelector('[data-novedad-chip]')) {
				var t = e.querySelector('h1,h2,h3,h4,h5,h6,.panel-tarjeta-titulo,strong') || e;
				t.appendChild(chip(clave));
			}
			e.addEventListener('click', function(){ vista(clave); });
		});
		// 2) Campos de formularios de Bricks: chip al lado del título de la pregunta.
		(nov[clave] || []).forEach(function(id){
			var inp = document.querySelector('[name="form-field-' + id + '"],[name="form-field-' + id + '[]"]');
			var g = inp && inp.closest('.form-group');
			if (!g) { return; }
			// Título de la pregunta: <label> en texto; <div class="label"> en opciones (no el <label> de cada opción).
			var l = g.querySelector(':scope > .label, :scope > label');
			if (l && !l.querySelector('[data-novedad-chip]')) { l.appendChild(chip(clave)); }
			g.classList.add('cl-nov-on'); g.setAttribute('data-novedad-grupo', clave);
			g.addEventListener('click', function(){ vista(clave); });
		});
		// 3) Chips que ya vienen en el HTML («Ver cómo queda»): clic en su fila.
		[].forEach.call(document.querySelectorAll('[data-novedad-chip="' + clave + '"]'), function(c){
			(c.parentNode || c).addEventListener('click', function(){ vista(clave); });
		});
	});
})();
</script>
	<?php
}, 45 );
