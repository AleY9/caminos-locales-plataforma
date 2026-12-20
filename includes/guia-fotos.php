<?php
/**
 * Guía visual de la foto principal en el panel (1.6.11).
 *
 * En la foto principal de emprendimiento, alojamiento y experiencia (y en «Foto o logo» de la ficha compacta):
 * - Tres formatos con dibujo: horizontal (ideal), cuadrada (sirve), vertical tachada (se corta).
 * - Zona segura: lo importante en el centro, con aire alrededor (los bordes se cortan).
 * - «Así se ve»: la foto con el mismo recorte que en la web (tarjeta 5:4, «Más alojamientos» 1:1,
 *   arriba de la ficha 16:9; si es vertical, entera sobre fondo difuminado, como el hero).
 * - 1.6.12: en las galerías (El lugar, Actividades, Más fotos, Fotos de tu trabajo), al lado del título, una píldora
 *   «✓ Los tres formatos sirven · al tocarlas se ven enteras» (las miniaturas se recortan, el visor las muestra enteras).
 * - Avisos al subir: foto vertical (y la foto horizontal de la galería que va a usar la tarjeta, includes/fotos-tarjeta.php)
 *   y foto chica (lado mayor menor a 1200 px; 600 en la ficha compacta).
 *
 * No toca los tres módulos de fotos: se agrega a la salida de sus shortcodes y trabaja sobre su HTML
 * (.clf-slot[data-slot="principal"]). Las medidas del archivo original se leen al elegirlo (antes de achicarlo).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'do_shortcode_tag', function ( $out, $tag ) {
	$tipos = array(
		'cl_panel_fotos'      => 'emprendimiento',
		'cl_panel_aloj_fotos' => 'alojamiento',
		'cl_panel_ev_fotos'   => 'experiencia',
	);
	if ( ! isset( $tipos[ $tag ] ) || '' === trim( (string) $out ) ) {
		return $out;
	}
	$tipo = $tipos[ $tag ];
	$id   = 0;
	if ( 'emprendimiento' === $tipo && function_exists( 'cl_panel_emp_id' ) ) {
		$id = (int) cl_panel_emp_id();
	} elseif ( 'alojamiento' === $tipo && function_exists( 'cl_aloj_id' ) ) {
		$id = (int) cl_aloj_id();
	} elseif ( 'experiencia' === $tipo && function_exists( 'cl_ev_id' ) ) {
		$id = (int) cl_ev_id();
	}
	if ( ! $id ) {
		return $out;
	}
	$servicio = 'emprendimiento' === $tipo && function_exists( 'cl_es_servicio' ) && cl_es_servicio( $id );
	$t        = (int) get_post_meta( $id, '_thumbnail_id', true );
	$m        = $t ? wp_get_attachment_metadata( $t ) : array();
	$otra     = ( ! $servicio && function_exists( 'cl_foto_galeria_horizontal' ) ) ? cl_foto_galeria_horizontal( $id ) : 0;
	$datos    = array(
		'tipo'     => $servicio ? 'servicio' : $tipo,
		'w'        => isset( $m['width'] ) ? (int) $m['width'] : 0,
		'h'        => isset( $m['height'] ) ? (int) $m['height'] : 0,
		'otra'     => $otra ? (string) wp_get_attachment_image_url( $otra, 'medium_large' ) : '',
	);
	return $out . '<script type="application/json" class="clg-datos">' . wp_json_encode( $datos ) . '</script>' . cl_guia_fotos_recursos();
}, 10, 2 );

function cl_guia_fotos_recursos() {
	static $hecho = false;
	if ( $hecho ) {
		return '';
	}
	$hecho = true;
	ob_start();
	?>
<style>
.clg{display:flex;flex-direction:column;gap:12px;background:#fbfaf6;border:1px solid #e0dacd;border-radius:12px;padding:12px}
.clg-formatos{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;text-align:center}
.clg-caja{height:58px;display:flex;align-items:center;justify-content:center}
.clg-f{position:relative;border:2px solid #5b8a4e;background:#e6efe2;border-radius:6px;overflow:hidden}
.clg-f.clg-no{border-color:#a3402f;background:#fbe3df}
.clg-f.clg-no::after{content:"";position:absolute;left:50%;top:50%;width:140%;height:3px;background:#a3402f;transform:translate(-50%,-50%) rotate(-60deg)}
.clg-f svg{position:absolute;inset:0;margin:auto;width:20px;height:20px}
.clg-t{font-size:13px;font-weight:700;line-height:1.25;margin-top:4px;color:#2f5a29}
.clg-t.clg-no{color:#8a2a1f}
.clg-s{font-size:12px;line-height:1.3;color:#5b6a68}
.clg-zona{display:flex;gap:12px;align-items:center;border-top:1px solid #e0dacd;padding-top:12px}
.clg-zona-d{position:relative;flex:none;width:96px;height:72px;border-radius:6px;background:#eeeae1;overflow:hidden}
.clg-zona-d i{position:absolute;display:block}
.clg-zona-p{font-size:13px;line-height:1.4;color:#3d4b49;margin:0}
.clg-vista{display:flex;flex-direction:column;gap:8px}
.clg-vista[hidden]{display:none}
.clg-vh{font-size:14px;font-weight:700;margin:0;color:#1f4645}
.clg-prev{display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap}
.clg-p{display:flex;flex-direction:column;gap:3px}
.clg-pi{position:relative;border-radius:6px;overflow:hidden;background:#eeeae1 center/cover no-repeat}
.clg-pi.clg-entera::before{content:"";position:absolute;inset:-12px;background:inherit;background-size:cover;filter:blur(8px) brightness(.8)}
.clg-pi.clg-entera::after{content:"";position:absolute;inset:0;background:var(--clg-img) right 8% center/contain no-repeat}
.clg-pl{font-size:12px;color:#5b6a68}
.clg-aviso{display:flex;flex-direction:column;gap:6px;background:#fdf0d5;color:#4a3a0c;border:1.5px solid #e0a43a;border-radius:10px;padding:10px 12px;font-size:15px;line-height:1.45}
.clg-aviso p{margin:0}
.clg-aviso strong{color:#7a4f06}
.clg-aviso strong::before{content:"⚠ "}
.clg-aviso[hidden]{display:none}
.clg-fila{display:flex;align-items:center;flex-wrap:wrap;gap:6px 12px}
.clg-mini{display:inline-flex;align-items:center;flex-wrap:wrap;gap:2px 5px;font-size:13px;font-weight:700;color:#2f5a29;background:#eef4ea;border-radius:999px;padding:3px 10px 3px 8px}
.clg-mini i{display:inline-block;border:1.5px solid #5b8a4e;border-radius:2px;background:#fff}
.clg-mini b{display:inline-flex;align-items:center;gap:5px;font-weight:700;white-space:nowrap}
.clg-mini span{font-weight:400;color:#3d4b49}
.clg-mini span::before{content:"· "}
@media(max-width:520px){.clg-mini{border-radius:12px;padding:5px 10px}.clg-mini span{flex-basis:100%}.clg-mini span::before{content:""}}
</style>
<script>
(function(){
function ic(){return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 16l5-5 4 4 3-3 6 6"/><circle cx="16" cy="9" r="1.6"/></svg>';}
function formato(w,h,ok,t,s){return '<div><div class="clg-caja"><div class="clg-f'+(ok?'':' clg-no')+'" style="width:'+w+'px;height:'+h+'px;color:'+(ok?'#2f5a29':'#8a2a1f')+'">'+ic()+'</div></div><div class="clg-t'+(ok?'':' clg-no')+'">'+(ok?'✓ ':'✗ ')+t+'</div><div class="clg-s">'+s+'</div></div>';}
function guia(tipo){
	var srv=tipo==='servicio';
	var h='<div class="clg" role="note" aria-label="Qué foto subir"><div class="clg-formatos">';
	h+=srv?formato(70,52,true,'Sirve','Acostada'):formato(76,57,true,'Ideal','Celular acostado');
	h+=srv?formato(52,52,true,'Ideal','Cuadrada o logo'):formato(52,52,true,'Sirve','Cuadrada');
	h+=formato(34,56,false,'Acá no','Vertical: se corta');
	h+='</div><div class="clg-zona"><div class="clg-zona-d" aria-hidden="true">'
	+'<i style="left:0;top:0;bottom:0;width:12px;background:#f4cfc8"></i><i style="right:0;top:0;bottom:0;width:12px;background:#f4cfc8"></i>'
	+'<i style="left:0;right:0;top:0;height:9px;background:#f6e3a8"></i><i style="left:0;right:0;bottom:0;height:9px;background:#f6e3a8"></i>'
	+'<i style="left:12px;right:12px;top:9px;bottom:9px;border:2px dashed #2f5a29;border-radius:4px"></i></div>'
	+'<p class="clg-zona-p"><strong>Lo importante, en el centro.</strong> Dejá aire alrededor: '+(srv?'los bordes se cortan en tu tarjeta.':'en la tarjeta se cortan los costados y arriba de tu ficha, arriba y abajo.')+'</p></div></div>';
	return h;
}
function previas(tipo){
	var p=[['Tarjeta',96,77,'t']];
	if(tipo==='servicio')p=[['Tarjeta',80,80,'t']];
	if(tipo==='alojamiento')p.push(['Más alojamientos',72,72,'c']);
	if(tipo!=='servicio')p.push(['Tu ficha en la compu',144,81,'h']);
	return p.map(function(x){return '<div class="clg-p"><div class="clg-pi" data-p="'+x[3]+'" style="width:'+x[1]+'px;height:'+x[2]+'px"></div><span class="clg-pl">'+x[0]+'</span></div>';}).join('');
}
// Galerías (El lugar, Actividades, Más fotos, Fotos de tu trabajo): sirven los tres formatos.
function galerias(raiz,tipo){
	raiz.querySelectorAll('.clf-sec').forEach(function(sec){
		var h=sec.querySelector(':scope > .clf-h');
		if(!h||sec.querySelector('.clg-mini')||!sec.querySelector('.clf-grilla .clf-slot[data-slot^="pres"],.clf-grilla .clf-slot[data-slot^="act"],.clf-grilla .clf-slot[data-slot^="g"]'))return;
		var fila=document.createElement('div');fila.className='clg-fila';h.parentNode.insertBefore(fila,h);fila.appendChild(h);
		var extra=tipo==='servicio'?'':'<span>al tocarlas se ven enteras</span>';
		fila.insertAdjacentHTML('beforeend','<span class="clg-mini" title="Horizontal, cuadrada o vertical: los tres formatos sirven. En la ficha se ven recortadas en la grilla y enteras al tocarlas."><b><i style="width:16px;height:12px"></i><i style="width:12px;height:12px"></i><i style="width:9px;height:14px"></i>✓ Los tres formatos sirven</b>'+extra+'</span>');
	});
}
function iniciar(){document.querySelectorAll('script.clg-datos').forEach(function(sd){
	var d;try{d=JSON.parse(sd.textContent);}catch(e){return;}
	var raiz=sd.previousElementSibling;while(raiz&&!(raiz.classList&&raiz.classList.contains('clf')))raiz=raiz.previousElementSibling;
	if(!raiz||raiz.dataset.clg)return;raiz.dataset.clg='1';
	galerias(raiz,d.tipo);
	var slot=raiz.querySelector('.clf-slot[data-slot="principal"]');if(!slot||slot.querySelector('.clg'))return;
	var lbl=slot.querySelector('.clf-ayuda')||slot.querySelector('.clf-lbl');
	lbl.insertAdjacentHTML('afterend',guia(d.tipo));
	var btns=slot.querySelector('.clf-btns');
	btns.insertAdjacentHTML('afterend','<div class="clg-vista" hidden><p class="clg-vh">Así se ve en la web</p><div class="clg-prev">'+previas(d.tipo)+'</div><div class="clg-aviso" hidden aria-live="polite"></div></div>');
	var vista=slot.querySelector('.clg-vista'),aviso=slot.querySelector('.clg-aviso'),caja=slot.querySelector('.clf-img');
	var W=d.w,H=d.h,OTRA=d.otra;
	// Medidas del archivo original, antes de que el panel lo achique (fase de captura: corre antes que el panel).
	slot.addEventListener('change',function(e){
		var f=e.target&&e.target.files&&e.target.files[0];if(!f||!window.createImageBitmap)return;
		W=0;H=0;var antes=(caja.querySelector('img')||{}).src||'';
		createImageBitmap(f,{imageOrientation:'from-image'}).then(function(b){W=b.width;H=b.height;if(b.close)b.close();if(((caja.querySelector('img')||{}).src||'')!==antes)pintar();}).catch(function(){});
	},true);
	function pintar(){
		var img=caja.querySelector('img');
		if(!img||!img.src){vista.hidden=true;aviso.hidden=true;return;}
		var url=img.src,i=new Image();
		i.onload=function(){
			var r=(W&&H)?W/H:i.naturalWidth/i.naturalHeight,vertical=r<0.9,mayor=Math.max(W,H);
			vista.hidden=false;
			vista.querySelectorAll('.clg-pi').forEach(function(b){
				var u=url;
				if(b.dataset.p!=='h'&&vertical&&OTRA)u=OTRA;
				b.style.backgroundImage='url("'+u.replace(/"/g,'%22')+'")';
				b.style.setProperty('--clg-img','url("'+url.replace(/"/g,'%22')+'")');
				b.classList.toggle('clg-entera',b.dataset.p==='h'&&r<1.2);
			});
			var m=[];
			if(vertical){
				if(d.tipo==='servicio')m.push(['Foto vertical','En tu tarjeta se pierde arriba y abajo. Si podés, subí una acostada o cuadrada.']);
				else if(OTRA)m.push(['Foto vertical','En tu ficha se ve, pero en tu tarjeta usamos otra de tus fotos que es horizontal (la que ves en «Tarjeta»). Si querés elegir vos, subí acá una con el celular acostado.']);
				else m.push(['Foto vertical','En tu tarjeta se pierde más de la mitad. Mejor una con el celular acostado. Si subís una horizontal en tus otras fotos, la tarjeta va a usar esa.']);
			}
			if(mayor&&mayor<(d.tipo==='servicio'?600:1200))m.push(['Foto chica','Mide '+W+' × '+H+' px y puede verse borrosa en pantallas grandes. Si tenés la foto original (no la que te llegó por WhatsApp), subí esa.']);
			aviso.textContent='';m.forEach(function(x){var p=document.createElement('p'),b=document.createElement('strong');b.textContent=x[0]+'.';p.appendChild(b);p.appendChild(document.createTextNode(' '+x[1]));aviso.appendChild(p);});aviso.hidden=!m.length;
		};
		i.src=url;
	}
	new MutationObserver(function(){pintar();}).observe(caja,{childList:true});
	pintar();
});}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',iniciar);else iniciar();
})();
</script>
	<?php
	return ob_get_clean();
}
