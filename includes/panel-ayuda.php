<?php
/**
 * Ayudas del panel (1.1.14).
 *
 * - El «?» con que empiezan los desplegables de ayuda («? Ideas para…») pasa a un ícono en círculo:
 *   <span class="cl-ayuda">?</span>. El estilo de .cl-ayuda está en el CSS de cada página del panel, en Bricks.
 *   Sirve para las ayudas de los formularios de Bricks y para las que arma el plugin («Qué fotos funcionan mejor»).
 * - La guía rápida de «¿Qué ofrecés?» (campo clhgui) se ve abierta si todavía no hay nada marcado.
 * - 1.5.0: aviso si la descripción empieza igual que la breve descripción.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_footer', function () {
	if ( ! function_exists( 'cl_panel_es_pagina' ) || ! is_page() || ! cl_panel_es_pagina( get_queried_object_id() ) ) {
		return;
	}
	?>
<script>
(function(){
	[].forEach.call(document.querySelectorAll('summary'), function(s){
		var t = s.firstChild;
		if (!t || t.nodeType !== 3 || !/^\s*\?\s*/.test(t.textContent)) { return; }
		t.textContent = t.textContent.replace(/^\s*\?\s*/, '');
		var i = document.createElement('span');
		i.className = 'cl-ayuda';
		i.setAttribute('aria-hidden', 'true');
		i.textContent = '?';
		s.insertBefore(i, t);
	});
	// 1.5.0: aviso si la descripción empieza igual que la breve descripción (emprendimiento: clbrev/cldesc;
	// experiencia: clevbr/clevde). La breve ya se ve arriba en la ficha y en la tarjeta: no hace falta repetirla.
	function norm(t){ return (t || '').toLowerCase().replace(/\s+/g, ' ').replace(/[.…,;:!¡?¿\s]+$/, '').trim(); }
	[['clbrev', 'cldesc'], ['clevbr', 'clevde']].forEach(function(par){
		var b = document.querySelector('[name="form-field-' + par[0] + '"]'), d = document.querySelector('[name="form-field-' + par[1] + '"]');
		if (!b || !d) { return; }
		var av = document.createElement('p');
		av.className = 'clp-dup'; av.setAttribute('role', 'status');
		av.style.cssText = 'display:none;background:#fdf0d5;color:#5c3a00;border-radius:10px;padding:8px 12px;font-size:14px;line-height:1.4;margin:8px 0 0';
		av.textContent = 'Tu descripción empieza con la misma frase que la breve descripción. Podés dejar la breve vacía: en tu tarjeta usamos la primera oración de tu descripción.';
		d.insertAdjacentElement('afterend', av);
		function ver(){
			var bb = norm(b.value), dd = norm(d.value).slice(0, bb.length + 2);
			av.style.display = (bb.length >= 20 && dd.indexOf(bb.slice(0, Math.min(bb.length, 60))) === 0) ? '' : 'none';
		}
		b.addEventListener('input', ver); d.addEventListener('input', ver); ver();
	});
	var g = document.querySelector('[data-cl="clhgui"]');
	if (g && document.querySelector('input[name^="form-field-clrubr"]') && !document.querySelector('input[name^="form-field-clrubr"]:checked')) {
		g.open = true;
	}
})();
</script>
	<?php
}, 40 );
