<?php
/**
 * 1.5.2 · Ventana «Cómo visitar el campo» en las fichas.
 *
 * Mismo modelo que la ventana de servicio (includes/servicios.php): el enlace sigue llevando a la página
 * /como-visitar-el-campo/ y este JavaScript lo intercepta para abrir el popup de Bricks
 * «Cómo visitar el campo (ventana)». Sin JavaScript, con Ctrl/Cmd + clic o si falta el popup, va a la página.
 *
 * - Enlace: cualquier <a data-cl-ventana="visitar"> (en el componente «Cómo es llegar y estar», 061a78, `cvlink`).
 * - Botón «atrás» del celular con la ventana abierta: cierra la ventana y deja al visitante en la ficha.
 * - El diseño de la ventana y el texto están en Bricks (plantillas «Cómo visitar el campo (ventana)» y
 *   «Cómo visitar el campo (contenido)»), para poder ajustarlos desde el editor.
 */

defined( 'ABSPATH' ) || exit;

function cl_visitar_ventana_id() {
	static $id = null;
	if ( null === $id ) {
		$t  = get_posts( array( 'post_type' => 'bricks_template', 'post_status' => 'publish', 'title' => 'Cómo visitar el campo (ventana)', 'numberposts' => 1, 'fields' => 'ids' ) );
		$id = $t ? (int) $t[0] : 0;
	}
	return $id;
}

add_action( 'wp_footer', function () {
	if ( is_admin() || ! is_singular( array( 'emprendimientos', 'evento' ) ) ) {
		return;
	}
	$pop = cl_visitar_ventana_id();
	if ( ! $pop ) {
		return;
	}
	?>
<script>
(function(){
	var POP = <?php echo (int) $pop; ?>;
	var el = document.querySelector('.brx-popup[data-popup-id="' + POP + '"]');
	if (!el) { return; }
	var conHistorial = false;
	document.addEventListener('click', function(e){
		var a = e.target.closest('a[data-cl-ventana="visitar"]');
		if (!a || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) { return; }
		if (typeof bricksOpenPopup !== 'function') { return; }
		e.preventDefault();
		bricksOpenPopup(el);
	});
	document.addEventListener('bricks/popup/open', function(e){
		if (String(e.detail && e.detail.popupId) !== String(POP)) { return; }
		history.pushState({ clVentana: POP }, '');
		conHistorial = true;
		// 1.6.7: la ventana se desplaza en un bloque interno; al volver a abrirla quedaba donde se dejó.
		[].forEach.call(el.querySelectorAll('*'), function(n){ if (n.scrollTop) { n.scrollTop = 0; } });
	});
	document.addEventListener('bricks/popup/close', function(e){
		if (String(e.detail && e.detail.popupId) !== String(POP)) { return; }
		if (conHistorial) { conHistorial = false; history.back(); }
	});
	window.addEventListener('popstate', function(){
		if (!conHistorial) { return; }
		conHistorial = false;
		if (typeof bricksClosePopup === 'function') { bricksClosePopup(POP); }
	});
})();
</script>
	<?php
}, 40 );
