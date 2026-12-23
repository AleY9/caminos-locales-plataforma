=== Caminos Locales Plataforma ===
Versión: 1.6.20 · Requiere: WordPress 6.4+, PHP 8.0+, Advanced Custom Fields, Bricks

Panel del emprendedor, fichas y funciones propias de caminoslocales.com. Reemplaza a los snippets
«CL – …» de Code Snippets, con el mismo código: los emprendedores no notan nada.

== Instalar (o pasar de snippets a plugin) ==
1. Backup (JetBackup).
2. Plugins → Añadir nuevo → Subir plugin → caminos-locales-plataforma.zip → Activar.
   Mientras los snippets sigan activos, el plugin no carga nada (aviso arriba en wp-admin): así nunca
   se repiten funciones ni da error crítico.
3. Code Snippets: desactivar los 16 snippets de la lista de abajo, uno atrás del otro. Al desactivarlos
   todos, el plugin toma su lugar en el pedido siguiente.
4. Herramientas → Caminos Locales: que no quede nada para arreglar.
5. Plugins → «Activar las actualizaciones automáticas».
6. Probar: una ficha de emprendimiento, una de alojamiento, una de experiencia y /panel/.
   Si algo falla: desactivar el plugin y volver a activar los snippets.

== Qué trae (cada módulo era un snippet) ==
modulos/capacidad-mcp-acf.php                (13) Capacidad MCP para escribir campos ACF
modulos/email-emprendimiento-alojamiento.php (14) Email del emprendimiento en alojamientos
modulos/fichas.php                           (15) CL – Fichas: campos ACF y funciones para Bricks
modulos/roles.php                            (16) CL – Roles del back office
modulos/subidas-fotos.php                    (18) CL – Subidas de fotos optimizadas
modulos/carpetas-medios.php                  (19) CL – Carpetas de medios
modulos/panel.php                            (20) CL – Panel
modulos/panel-fotos.php                      (21) CL – Panel: Fotos
modulos/panel-alojamientos.php               (22) CL – Panel: Alojamientos
modulos/panel-eventos.php                    (23) CL – Panel: Eventos (experiencias)
modulos/panel-cuenta.php                     (24) CL – Panel: Cuenta
modulos/redirecciones-sumate.php             (25) CL – Redirecciones de Sumate
modulos/equipamiento-heredado.php            (27) CL – Equipamiento heredado
modulos/capacidad-terminos.php               (28) CL – Capacidad: términos
modulos/fotos-grupo.php                      (29) CL – Fotos Grupo ({cl_fotos:grupo})
modulos/admin-donde-ocurre.php               (30) CL – Admin: condiciones según «¿Dónde ocurre?» (solo wp-admin)

Las funciones siguen con el prefijo cl_: Bricks no cambia.

== Seguridad ==
* El Diagnóstico avisa si el sitio de producción tiene activa la ejecución de PHP por MCP
  (BRICKS_ENABLE_PHP_ABILITIES): eso va solo en el staging.
* El staging nunca se pasa a producción («Push to Live»): pisaría lo que cargan los emprendedores.
  Los cambios llegan a producción como versión nueva del plugin.

== Cambios ==
1.6.20
* Experiencias: «Lo que conviene saber». Tres preguntas opcionales en el panel (quiénes pueden venir, punto de encuentro, qué pasa si llueve); la ficha muestra solo lo contestado. Campos ACF quienes_pueden,
  punto_de_encuentro y si_llueve (includes/conviene-saber.php). El bloque de la ficha va en Bricks.

1.6.19
* Panel, Presentación: el campo de video pasa a ser «Video o nota sobre tu proyecto» y acepta cualquier enlace. Si es
  de YouTube o Vimeo se ve el video en la ficha; si es una nota u otro sitio, una tarjeta («Mirá la nota»)
  debajo de «¿Quiénes somos?». «Sitio web», en Contacto, queda para la web propia.

1.6.18
* Fichas de emprendimientos: vuelve el botón «Visitá nuestro sitio Web» en los que cargaron su web desde el panel.
  El panel guardaba el dato en otro formato y el botón no aparecía. Las fichas ya guardadas se corrigen solas al
  actualizar. Si la web está oculta en Contacto, el botón no se muestra.
* Actualizaciones: «Volver a comprobar» encuentra la versión nueva a la primera.

1.6.17
* Las fotos que se ven al abrir cada página cargan antes en la primera visita, como en las fichas (1.6.16): la foto
  de Inicio, la de las entradas del blog, las primeras tarjetas de Emprendimientos, Alojamientos, Experiencias,
  Servicios locales y Blog, las primeras de cada categoría o región, y el logo de las fichas compactas.

1.6.16
* Fichas (emprendimiento, alojamiento y experiencia): la foto principal aparece antes en la primera visita. Ya no
  espera al resto de la página (sin carga diferida y con precarga), se usa una medida más liviana según la pantalla
  y, mientras llega, en compu el fondo es verde en lugar de blanco (el título se lee siempre).

1.6.15
* Panel, «Ver cómo queda»: los botones de enlace (.clv-link, p. ej. «Revisar y publicar en wp-admin (solo admin)»)
  con relleno y texto centrado; en el celular el texto ya no queda pegado al borde.

1.6.14
* Panel, fotos: en el celular la píldora de las galerías va en dos líneas parejas («✓ Los tres formatos sirven» y
  «al tocarlas se ven enteras»). Aviso de foto vertical o chica más visible: borde y amarillo de los avisos del
  sitio, ícono y título en negrita.

1.6.13
* Panel, galerías: la píldora dice «✓ Los tres formatos sirven» (antes «Las tres sirven»).

1.6.12
* Panel, galerías (El lugar, Actividades, Más fotos del alojamiento y de la experiencia, Fotos de tu trabajo):
  al lado del título, una píldora con los tres formatos «✓ Las tres sirven · al tocarlas se ven enteras».

1.6.11
* Panel, foto principal (emprendimiento, alojamiento, experiencia y «Foto o logo» de la ficha compacta):
  guía con dibujos de los tres formatos (horizontal ideal, cuadrada sirve, vertical tachada), zona segura
  («lo importante en el centro, con aire alrededor») y «Así se ve en la web» con el mismo recorte que la
  tarjeta, «Más alojamientos» y arriba de la ficha. Avisos al subir si la foto es vertical o chica
  (lado mayor menor a 1200 px; 600 en la ficha compacta). Textos de ayuda de la foto principal más cortos (includes/guia-fotos.php).
* Tarjetas: si la foto principal es vertical, la tarjeta usa la primera foto horizontal de la galería de la
  ficha (o la primera casi cuadrada). La ficha sigue con la foto principal. Solo en bucles de Bricks y en
  «Entradas relacionadas»; no en servicios (includes/fotos-tarjeta.php). Sin cambios en Bricks. También las
  tarjetas de experiencias que arma el código (próximas experiencias del emprendimiento y «Ver cómo queda»).

1.6.10
* Panel: al guardar una descripción (emprendimiento, alojamiento o experiencia) se conservan los enlaces que
  ya tenía, si su texto sigue estando. Antes se perdían. Desde el panel no se agregan enlaces nuevos.

1.6.9
* Productores sin local: en el paso «Qué ofrecés», con el rubro Productos locales aparece la pregunta
  opcional «¿Dónde se consiguen tus productos?» (campo ACF donde_conseguir, textarea de hasta 500 caracteres,
  un lugar por línea). Campo de Bricks cldcon y ayuda clhdco en el formulario hdwoie; se ven solo con
  Productos locales marcado. La ficha completa y la ventana de servicio lo muestran con la nota «Caminos
  Locales no vende ni intermedia en la venta» (Bricks, con condición de rubro).
  Antes de publicar este release en producción: crear el campo ACF (clave field_cl_donde_conseguir) y los
  elementos de Bricks (ver PR).

1.6.8
* Panel, Contacto: el aviso «el cambio de email lo revisa Caminos Locales» solo aparece si la revisión está
  prendida (hoy no: los cambios se publican al momento). En la ficha completa queda «A este email llegan las
  consultas del formulario de tu ficha»; en la simple, sin aviso.
* Aviso al email anterior: si un emprendedor cambia el email de una ficha publicada, al email que había le
  llega un correo («Cambió el email de tu ficha. Si no fuiste vos, escribinos»). No se manda si el cambio lo
  hace un administrador.
* WhatsApp solo con celular: con un fijo uruguayo (598 + 8 cifras que no empiezan con 9) no se arma el botón
  de WhatsApp (fichas, experiencias y ventana de servicio); el número se sigue mostrando como teléfono.
* Mensaje de invitación por WhatsApp: suma «Después entrás con tu email y contraseña en caminoslocales.com/acceso/».
* «Temas que te identifican»: la ayuda dice para qué sirven («Los vamos a usar para que te encuentren por tema»).
* Redirección de /propuesta/: busca Quiénes somos por su dirección y no por el ID (en el staging tiene otro).

1.6.7
* Ventana «Cómo visitar el campo»: al volver a abrirla empieza arriba (antes quedaba donde se había dejado).

1.6.6
* Ventana de servicio: si la descripción es larga, se muestran unas 8 líneas con «Leer más / Leer menos»
  (solo cuando sobran 3 líneas o más). En el celular se esconde el botón de cookies mientras la ventana
  está abierta (tapaba el WhatsApp de la barra fija del pie). El resto del cambio de la ventana (botones a
  la derecha y fijos, barra en el celular, zona en una línea) está en Bricks, plantilla «Servicio (ventana)».
* Mascotas: el ejemplo de «Aclaración sobre mascotas» cambia según la respuesta. Con Sí o A consultar:
  «Ej: Perros con correa · Hasta 2 mascotas»; con No: «Ej: Por el ganado · Perros de asistencia sí».
  Alojamientos (clmasc → clmasa) y experiencias (clevma → clevmn).

1.6.5
* Contacto oculto: lo que Bricks arma por REST para el visitante (bricks/v1/: la ventana de servicio,
  «cargar más», filtros) respeta «¿Qué se muestra en la web?». Antes la ventana mostraba el botón
  «Escribirle por email» (y los de redes o web) aunque el dato estuviera oculto.
* Fotos de la ficha compacta: la imagen extra pasa a «Afiche o foto vertical (opcional)», con texto nuevo;
  el consejo general dice «Horizontales (salvo el afiche)». Si suben una foto horizontal ahí, el panel
  avisa y sugiere «Fotos de tu trabajo». La vista previa del panel la muestra entera.

1.6.4
* Mi panel: datos nuevos para Bricks. cl_pi('saludo') (saluda con el nombre de la cuenta, no del
  emprendimiento); cl_pi('faltan_links') («Te falta» con un enlace al paso de cada cosa,
  cl_panel_url_falta()); chips de estado parejos en las 4 tarjetas: cl_pi('lugar_chip'/'lugar_chip_slug'),
  cl_aloj_pi('chip'/'chip_slug'), cl_ev_pi('chip'/'chip_slug') (slugs publish · pending · draft, como el chip
  de Mi emprendimiento).
* «Compartí tu ficha»: cl_pi('publicada'), cl_pi('url_ver'), cl_pi('wa_compartir') y botones «Copiar enlace»
  con el atributo data-cl-copiar="url".

1.6.3
* Mi panel, carga asistida (solo admin): dos recuadros separados. «Ver y editar un emprendimiento» (amarillo:
  selector, dueño/invitación, fotos en redes, cómo nos conoció, borrar al final) y «Crear un emprendimiento
  nuevo» (aparte, fondo claro y borde punteado: campo, botón y procedimiento). En compu (≥992 px) uno al lado del
  otro, alineados con la grilla nueva de Mi panel; en celular, uno debajo del otro. Los estilos pasan de estar
  en línea a clases (clp_panel_admin_css()).
* Criterio: las herramientas internas de admin van completas en el plugin (diseño incluido); lo que ven
  emprendedores y visitantes, en Bricks.

1.6.2
* Mascotas: se suman los dos cambios de la 1.6.0 que habían quedado afuera de main (texto del hero
  {echo:cl_mascotas_corto} y término «Mascotas» de «Especial para», que pone y saca el sistema, con el orden
  del filtro en la meta de término cl_orden).
* «Especial para»: opción «Niños y niñas» (slug ninos) para experiencias. Orden del filtro: Familias,
  Niños y niñas, Grupos, Parejas, Mascotas. Marcada como novedad en la pregunta (clevep).
* Novedades: el chip «Nuevo» pasa a lleno (verde oscuro) y la pregunta del formulario se marca con un recuadro
  verde claro; los dos se van con el clic.

1.6.1
* Novedades del panel (includes/novedades.php): chip «Nuevo» en lo que se suma al panel. Se va cuando la
  persona hace clic en el elemento (meta de usuario _cl_novedades_vistas) o solo a los 30 días. No se muestra a
  quien se registró después de la fecha de la novedad. Dónde se marca: atributo data-novedad="clave" en Bricks;
  campos de formularios en cl_novedades(); sugerencias de «Ver cómo queda» con un cuarto valor.
  {echo:cl_novedad('clave')} sirve como condición en Bricks. Primera novedad: Mascotas (preguntas clmasc y
  clevma, y la sugerencia en «Ver cómo queda»).

1.6.0
* Mascotas en alojamientos y experiencias, cada uno por separado (includes/mascotas.php): «¿Se aceptan
  mascotas?» Sí / No / A consultar, una aclaración corta y «Animales que hay en el lugar» (los tres opcionales,
  150 caracteres). Campos ACF locales mascotas, mascotas_aclaracion y animales_en_el_lugar.
  Panel: alojamiento, paso «Cómo es» (clmasc, clmasa, clanim); experiencia, paso «Datos» (clevma, clevmn, clevan).
  Sin marcar no se toca lo guardado. «Mascotas» como sugerencia opcional en «Ver cómo queda».
  Ficha: [cl_mascotas] (huella + frase + aclaración + animales) y {echo:cl_mascotas_hay} para la condición.
  Hero: {echo:cl_mascotas_corto} («Acepta mascotas» / «Mascotas a consultar»; con «No» no va arriba).
  Filtro: con «Sí», la ficha lleva el término «Mascotas» (slug mascotas) de «Especial para», que pone y saca
  el sistema; así sale como opción en el filtro. No aparece en el panel ni en el texto «Especial para…».
  Orden de las opciones: meta de término cl_orden (Familias, Grupos, Parejas, Mascotas); los filtros de Bricks
  ordenan por meta_value_num con la clave cl_orden.

1.5.7
* Redirección 301 de /experiencias/ al listado de Experiencias (10272, /agenda/), en
  modulos/redirecciones-sumate.php. Antes WordPress adivinaba /panel/experiencias/ y mandaba al acceso del panel.
  Es provisoria: cuando el listado pase a /experiencias/ (cambio de direcciones), hay que sacar esta línea.

1.5.6
* Ayuda de la foto principal (emprendimiento, alojamiento y experiencia): cómo sacarla (celular acostado, luz de
  día, el lugar entero con su entorno, lo importante lejos de los bordes porque en el celular se recorta).
  Va con el ajuste del hero de fotos verticales del 05/12 (CSS general de Bricks).

1.5.5
* Direcciones sin signos raros: al guardar, los signos que no son ASCII del título («·», «–», «•», «|»…) no
  pasan a la dirección (antes quedaba …airbnb-%c2%b7-ana-perez/). Para el formato «Servicio · Nombre» que sugiere
  la ayuda del nombre en el panel. Solo afecta direcciones nuevas o al volver a armarlas (includes/titulos.php).

1.5.4
* Redirección 301 de /propuesta/ a Quiénes somos (29158), en modulos/redirecciones-sumate.php
  (la página Propuesta, 2056, quedó en borrador). Faltó en la 1.5.3.

1.5.3
* Ubicación: tercera opción «Solo la zona» en el paso Ubicación del panel (radio clubpu, valor «Zona»; idea de
  Ana Laura, Aurora de las Sierras). El emprendedor pega igual su mapa exacto. En la ficha (emprendimiento,
  alojamientos y experiencias en el emprendimiento) se ve un mapa sin lugar marcado, con un círculo de 4 km que
  incluye el lugar real y el centro corrido entre 0,8 y 1,8 km (fijo por emprendimiento). Sin dirección, sin
  «Cómo llegar» y sin botón de ruta; el aviso {echo:cl_ubicacion_aviso} dice que el mapa muestra la zona aproximada.
  En el panel, la vista del mapa explica la opción y muestra cómo queda la zona. Si el mapa guardado no tiene
  coordenadas, pide pegar el enlace de Compartir. Meta _cl_ubicacion_zona (includes/ubicacion-privada.php).

1.5.2
* Ventana «Cómo visitar el campo» en las fichas de emprendimientos y experiencias (includes/ventana-visitar.php),
  con el mismo modelo que la ventana de servicio: el enlace <a data-cl-ventana="visitar"> (componente «Cómo es llegar
  y estar», `cvlink`) sigue llevando a /como-visitar-el-campo/ y el JavaScript abre en su lugar el popup de Bricks
  «Cómo visitar el campo (ventana)». Así no se sale de la ficha. Sin JavaScript o con Ctrl/Cmd + clic, va a la página.
  Con la ventana abierta, el botón «atrás» del celular cierra la ventana en vez de salir de la ficha.
  Diseño y texto en Bricks (plantillas «… (ventana)» y «… (contenido)»).

1.5.1
* Sesión recordada de 6 meses para emprendedores (includes/sesion-larga.php, filtro auth_cookie_expiration):
  con «Recordarme» en /acceso/ y al crear la cuenta con una invitación. Antes, 14 días: los emprendedores que entran
  cada tanto no podían volver a entrar (caso Fernando, 01/12). Administradores y demás perfiles, sin cambios.
  Se corta al cerrar sesión o al cambiar la contraseña.

1.5.0
* «Ver cómo queda»: la tarjeta de muestra es igual a la tarjeta real del listado (lección del 01/12: Aurora esperaba
  ver la breve descripción y la tarjeta real mostraba el comienzo de la descripción).
  Emprendimiento: foto 5:4, título y breve descripción (o el comienzo de la descripción); sin lugar ni chips.
  Alojamiento: título, emprendimiento · localidad y el comienzo de la descripción; sin precio.
  Experiencia: cuándo, título, quién y dónde, y la breve (o el comienzo de la descripción); sin precio.
  cl_tarjeta_extracto(): 30 palabras, como el «Extracto» de Bricks.
* Breve descripción opcional (antes, obligatoria en la ficha completa): {echo:cl_breve} da la breve propia o, si
  está vacía, la primera oración de la descripción (cl_panel_breve_de, hasta 180 caracteres). La usan las tarjetas y
  «Ver cómo queda». El hero de la ficha muestra solo la breve propia. «Antes de publicar»: la breve pasa a opcional;
  el «Perfil en construcción» pide la breve o la descripción.
* Panel: aviso si la descripción empieza con la misma frase que la breve descripción (emprendimiento y experiencia).
* Después de publicar (mensaje en pantalla y correo): «¿Algo no salió como esperabas? Contanos en el Buzón de
  sugerencias» (cl_buzon_invitacion).

1.4.9
* Rubro nuevo «Talleres y asesorías» (slug talleres-y-asesorias; se crea una vez, opción clp_rubro_talleres_149):
  quien va a otros predios a enseñar o asesorar. Pide la zona de trabajo como los otros servicios que se trasladan.
  Ícono en el filtro de Servicios locales.
* «¿Qué ofrecés?» en tres grupos con título (los agrega el panel antes de la primera opción de cada grupo; el orden
  de las opciones lo da Bricks): «Recibís gente en tu lugar» (Alojamiento, Actividades y experiencias) · «Producís o
  cocinás» (Comida, Productos locales) · «Vas a donde te necesitan» (Guía local, Talleres y asesorías, Transporte
  local, Servicios para alojamientos, Construcción y oficios).

1.4.8
* Hero de las fichas (includes/hero.php): {echo:cl_hero_vertical} da '1' si la foto principal es vertical o casi
  cuadrada (ancho menor a 1,2 veces el alto). En Bricks es el atributo data-vertical de la sección del hero; con '1',
  en escritorio el fondo es la misma foto difuminada y la foto entera va a la derecha (CSS del bloque cl-hero).
* Panel, paso Fotos: la ayuda de la foto principal (emprendimiento, alojamiento y experiencia) pide una foto
  horizontal («con el celular acostado»).

1.4.7
* Zona de trabajo: a quien tiene un rubro de servicio que por sí solo no pide la zona (p. ej. Productos locales con
  Actividades) se le pregunta en Ubicación «¿También trabajás fuera de tu lugar?» (radio clsfue del formulario
  pqgjw0 → servicio_fuera: Sí / No, por defecto No). Con Sí aparecen «Tu zona de trabajo», el alcance y la
  aclaración. Para recorridos, talleres o asesoramiento en otros predios sin forzar otro rubro.
* La tarjeta y la ventana de Servicios locales muestran el alcance y la aclaración solo si al emprendimiento se le
  pide la zona (cl_srv_zona, cl_srv_zona_nota); si no, solo la localidad. Lo que se ve se puede editar en el panel.
  El filtro por zona tampoco cuenta «En todo el país» si no se le pide la zona.
* Una vez (opción clp_fuera_147): las fichas sin zona por el rubro que tenían guardado un alcance más allá de su
  localidad o una aclaración quedan con Sí.

1.4.6
* Ubicación privada: la vista del mapa del panel ([cl_panel_mapa]) muestra «Elegiste no mostrar la ubicación
  exacta…» al elegir No (sin guardar; CSS en includes/ubicacion-privada.php), en lugar de «Todavía no hay mapa…» o
  del mapa cargado.
* Alojamientos: la capacidad pasa a obligatoria en «Ver cómo queda» y para publicar (el formulario ya la exigía).
* De dónde llegan las solicitudes (includes/origen.php): un script anota en el navegador (localStorage cl_origen)
  de dónde vino la visita (sitio que la trajo, utm_source o ?desde=, o «directo»); «Pedí sumarte» lo manda en un
  campo oculto y queda en la solicitud y en el aviso («Llegó desde»). Sin preguntas nuevas en el formulario.
  Pregunta opcional «¿Cómo conociste Caminos Locales?» al final de «Ver cómo queda» del emprendimiento (meta
  _cl_como_conocio, se guarda al momento). El recuadro de carga asistida muestra las dos cosas.
* Borrar emprendimiento (includes/borrar-emprendimiento.php), solo administradores, en el recuadro de carga asistida:
  muestra qué se va a la papelera (ficha, alojamientos y experiencias) y pide escribir el nombre para confirmar.
  Todo a la papelera; se anulan sus invitaciones sin usar; las fotos y la cuenta del dueño no se tocan. Registro en
  la meta _cl_borrado.
* Texto alternativo (includes/texto-alternativo.php): las fotos de las fichas sin texto alternativo reciben el nombre
  de la ficha (foto principal) o «Nombre – foto N». Al guardar una ficha y una vez en todas (opción clp_alt_146).
  Nunca reemplaza un texto escrito.
1.4.5
* Fotos en redes (includes/fotos-redes.php): casilla «Caminos Locales puede usar mis fotos en sus redes sociales»,
  marcada, al final de las fotos del emprendimiento ([cl_panel_fotos]) y, si no tiene página propia, al final de las
  fotos del alojamiento ([cl_panel_aloj_fotos]). Una decisión por emprendimiento: meta _cl_fotos_redes ('1', '0' o
  vacío = sin decidir) y _cl_fotos_redes_fecha. Si el emprendedor la ve sin haber decidido, queda «sí» con la fecha;
  lo que carga el admin no registra nada. Desmarcar o marcar se guarda al momento (admin-ajax cl_fotos_redes) y va
  a los avisos. cl_fotos_redes( $emp ) da true solo con «sí». El recuadro de carga asistida de Mi panel muestra
  el estado.
1.4.4
* «Ver cómo queda» (emprendimiento, alojamiento y experiencia): lo opcional ya cargado se ve con ✓ (antes solo
  aparecía lo que faltaba). En el emprendimiento se suma «Dirección» como opcional, y con la ubicación privada,
  la fila «Ubicación exacta: la pasás por WhatsApp» con «Cambiar».
1.4.3
* «Tu zona de trabajo» (paso Ubicación) se pregunta solo en la ficha de servicio o si la ficha tiene un servicio que
  se traslada (Transporte local, Guía local, Servicios para alojamientos, Construcción y oficios): cl_srv_pide_zona().
  Una ficha que recibe visitantes y marca Comida o Productos locales (los ofrece en el lugar) ya no la ve; en
  Servicios locales su zona es la localidad.
1.4.2
* Ubicación privada (includes/ubicacion-privada.php): en el paso Ubicación, «¿Mostrás la ubicación exacta en la web?»
  (radio clubpu del formulario pqgjw0; valor {echo:cl_panel_valor('ubicacion_publica')}, por defecto Sí). Con No
  (meta _cl_ubicacion_privada = 1): en las páginas públicas se leen vacíos el mapa, la dirección y «Cómo llegar» del
  emprendimiento y el mapa propio de sus alojamientos (también en las experiencias que ocurren en el emprendimiento);
  la localidad y la región se siguen viendo. {echo:cl_ubicacion_aviso} da el aviso para el visitante («La ubicación
  exacta y cómo llegar se pasan por WhatsApp al confirmar la reserva.») o ''. En el panel se ocultan el mapa, la
  dirección y «Cómo llegar», y «Ver cómo queda» y el progreso no los sugieren. En la ficha de servicio la pregunta
  no se muestra.
1.4.1
* Una sola vez, al entrar un administrador a wp-admin (opción clp_srv_ids_141): la plantilla «Single Servicio» pasa sus IDs de elementos de 5 y 7 letras a 6
  (sscab→sscab0, sstx→sstx00, ssizq→ssizq0…), los mismos que ya tiene el staging. Respaldo del árbol anterior en la
  meta _clp_respaldo_ids_141. Con IDs inválidos, Bricks no dejaba editar la plantilla por MCP. Después, en Bricks:
  condición {echo:cl_srv_breve_auto} vacío en ssbrev y galería ssgal1 ({cl_fotos:fotos_actividades}) en ssizq0.
1.4.0
* Fichas simples (includes/fichas-simples.php): el panel arma el recorrido según el tipo de ficha, que sale de
  «Qué ofrecés»: servicio (ficha compacta), solo alojamiento («No, solo mis alojamientos») o completa.
  cl_pi('tipo') da servicio · solo_alojamiento · completa, y cl_pi('pasos_total') 4 o 6.
* Servicio y solo alojamiento: pasos Qué ofrecés · Presentación · Ubicación · Contacto · Ver cómo queda (Fotos y
  Otros datos redirigen a Presentación). Para publicar alcanza con nombre, qué ofrece, región y localidad y un
  contacto; sin «perfil en construcción».
* Servicio: foto o logo e idiomas en Presentación; una sola descripción (la breve se arma sola con la primera
  oración, meta _cl_breve_auto, mientras no haya una propia); «Nombre (tuyo o de tu servicio)»; en Ubicación,
  primero la zona de trabajo y el mapa plegado en «¿Atendés en un lugar fijo?»; en Contacto, «¿Dónde aparece tu
  servicio?» primero. El progreso de Mi panel ya no pide el mapa ni la breve.
* Servicio: hasta 4 «Fotos de tu trabajo» sin pasar a la ficha completa (foto1–foto4 de fotos_actividades: si un
  día pasa a completa, quedan como fotos de actividades). En Bricks, galería {cl_fotos:fotos_actividades} en
  Single Servicio (28729, ssgal1) y en la ventana (28730, pvgal1). {echo:cl_srv_breve_auto}: la breve automática
  no se muestra en la ficha ni en la ventana (condición en ssbrev y pvbrev).
* Solo alojamiento: Presentación pide solo el nombre; «Ver cómo queda» explica que se ven sus alojamientos y
  lleva a «Mis alojamientos».
* Contacto (todos): «Qué datos se muestran en la web» plegado (por defecto se muestra todo).
* Servicios locales y Servicios para contratar: orden aleatorio que cambia una vez por día, como el resto.
* «Ver la ficha completa ↗» → «Ver tu ficha ↗».
* «Si hay traslado: ¿cómo es?» (traslado_nota) acepta hasta 260 caracteres (antes 200), pedido de Cabañas Don Cleto
  (era el PR #27). En Bricks, el campo clntra (clnivf de 28613) pasa a texto largo con maxLength 260.
* En Bricks (página 28262): campos clidio y clidot en el formulario 2ikuem; Shortcode [cl_panel_fotos] en
  Presentación para el servicio; clbrev sin «obligatorio» (lo exige el código en la completa); condición
  tipo == completa en clpas5, clpas6; «Paso N de
  {echo:cl_pi('pasos_total')}»; textos de introducción por tipo; «Siguiente» de Contacto según el tipo.
  Mi panel (22812): «Mi inscripción» (pnins0) no se muestra en las fichas de servicio.
1.3.3
* «Especial para» de una sola opción: en el panel, «¿Para quién está pensado especialmente?» con Para todos
  (por defecto, guarda sin término) · Parejas · Familias · Grupos. cl_aloj_valor('especial') y
  cl_ev_valor('especial') dan el slug o «todos» (también en fichas nuevas). Una sola vez (opción
  clp_especial_133): las fichas con más de una marca pasan a «Para todos». En Bricks, los campos clespe
  (k7bn7x de 28320) y clevep (wvwtpg de 28334) pasan a botones de opción con «todos:Para todos».
* Temas que te identifican: ayuda «Elegí los que más te identifican, hasta 5…» y, con más de 5, un aviso que
  no bloquea.
1.3.2
* Directorio de la red: los emprendimientos sin página propia (solo sus alojamientos, como Gaia) llevan a su
  primer alojamiento publicado. Función nueva cl_red_ficha_txt: «Ver alojamiento →» en esos casos y «Ver ficha →»
  en el resto. En Bricks, el texto de prinf0 (página 28993 / 28899) pasa a {echo:cl_red_ficha_txt}.
* Títulos sin punto final (includes/titulos.php): al guardar se saca el punto final del nombre de emprendimientos,
  alojamientos y experiencias, y de la localidad. No toca «...», «…» ni «etc.».
1.3.1
* Directorio de la red: en el paso Contacto, la casilla única pasa a «¿Qué se muestra en el directorio de la red?»
  con Teléfono / WhatsApp (marcada por defecto) y Email (desmarcada por defecto; se muestra solo si el emprendedor
  la marca). Meta _cl_red_visibles. La persona de contacto se muestra siempre. Sin nada marcado, aparece «Prefiere
  que lo contacten por su ficha».
1.3.0
* Orden de los alojamientos (includes/orden-alojamientos.php): en «Mis alojamientos», botones ↑ ↓ para elegir
  cuál se ve primero (pedido de Cabañas Don Cleto). Se guarda en menu_order (1, 2, 3…); los nuevos y los
  duplicados van al final. Una vez, al actualizar: se numeran los que ya existen por fecha de creación.
  En Bricks, los bucles de alojamientos del emprendimiento ordenan por «Menu order» ascendente: Single
  Emprendimientos zhynze y yxyjhi, Single Alojamiento 0n16mf («Más alojamientos»). La redirección de los
  emprendimientos sin página propia va al primero de ese orden.
* Orden de las experiencias (includes/orden-experiencias.php): las que tienen fecha siguen ordenándose solas
  por fecha; las de «Todo el año o a coordinar» van después en el orden que elige el emprendedor con ↑ ↓ en
  «Mis experiencias». Se guarda en menu_order y en _cl_ev_orden = 90000000 + menu_order (antes 99999999), así
  que lo respetan todos los listados (ficha del emprendimiento, «Otras experiencias», Experiencias). Una vez:
  se numeran las existentes por nombre (el orden en que se veían).
* Directorio de la red (includes/directorio-red.php): página /panel/red/ (hija de Mi panel) con todos los
  emprendimientos publicados, su persona de contacto, teléfono, WhatsApp y email, solo para la red. Bucle de
  Bricks con la clase cl-loop-red; funciones {echo:cl_red_persona}, cl_red_tel, cl_red_wa, cl_red_email,
  cl_red_lugar, cl_red_rubros, cl_red_ficha, cl_red_oculto; filtros con [cl_red_filtros] (?rubro= y ?q=).
* Paso Contacto: campo «Persona de contacto» (clpers → persona_contacto) y casilla «Mostrar mi teléfono, WhatsApp
  y email en el directorio de la red» (clcred + oculto clcrex, marcada por defecto). Desmarcada: meta
  _cl_red_oculto = 1; la ficha sigue en el directorio sin datos de contacto. Mi panel: tarjeta «Directorio de la
  red» (clpred).
1.2.3
* Paso Fotos de la experiencia: el texto de arriba dice «Si la experiencia todavía no se hizo, podés usar
  fotos de otras veces o del lugar» (antes: «Si todavía no la hiciste, usá fotos de una edición anterior…»).
1.2.2
* «Crear invitación» o «Descartar» sobre una solicitud que ya está en la papelera: avisa que está descartada y
  lleva a la papelera, en lugar de crear una invitación para una ficha que no existe (después daba 404).
1.2.1
* Invitación para una ficha que vino de «Pedí sumarte»: el mensaje de WhatsApp responde a ese pedido («Te escribo
  por tu pedido para sumar…»), para que no parezca otra cosa.
* El aviso de una solicitud pasa a HTML, con el mismo formato que el de Bricks y botones (Ver borrador,
  Completar en Mi panel, Crear invitación, Descartar).
* Si psform tiene también la acción Email de Bricks (transición), el plugin no repite la confirmación.
1.2.0
* Solicitudes de «Pedí sumarte» (includes/solicitudes.php): el formulario psform (28427) usa la acción
  «Personalizada». Con lo que manda la persona se crea un emprendimiento en borrador a nombre del admin
  (nombre, localidad, rubros, WhatsApp, email, web o redes); nunca se publica solo. Correo al admin con
  «Ver borrador», «Crear invitación» y «Descartar (spam)» (pantalla de confirmación en wp-admin).
  Antibots propios: token de un solo uso con tiempo mínimo de llenado (campo oculto pstokn =
  {echo:cl_sol_token}, página sin caché) y hasta 3 envíos por hora por IP.
* Contacto visible (includes/ficha-minima.php): casillas «Se muestra en la web» en el paso Contacto (clcvis +
  oculto clcvix), meta _cl_contacto_oculto. En las páginas públicas los datos ocultos se leen vacíos. Reemplaza
  a «¿Publicamos tu teléfono en la web?» (telefono_publico): las compactas que respondieron «No» quedan con el
  teléfono oculto; las que no respondieron pasan a mostrarlo. La red sigue viendo el teléfono en Servicios locales y Prestadores.
* Ficha mínima: «Publicar perfil en construcción» en «Ver cómo queda» cuando falta algo de la ficha completa.
  Mínimo: nombre, qué ofrece, región y localidad y un contacto visible; si no es ficha compacta, además foto
  principal y breve descripción. {echo:cl_en_construccion} para la marca «Perfil en construcción» (solo fichas
  completas: las compactas no tienen página) y
  [cl_srv_icono_ficha] (ícono del rubro para tarjetas sin foto; la condición usa {echo:cl_srv_icono_ficha}).
* Listados: Emprendimientos (pvnicx) e Inicio (gcwygx) solo con fichas que cumplen el mínimo (_cl_sin_minimo,
  por ID). Orden aleatorio con semilla diaria en Emprendimientos, Alojamientos (291c69) e Inicio; purga de
  LiteSpeed a las 00:05 (cron clp_orden_diario). Experiencias sigue por fecha.
1.1.15
* Arreglo urgente: Inicio daba error 500 (la consulta del listado no terminaba). Los filtros que sacan de los
  listados de turismo las fichas compactas (_cl_servicio) y los emprendimientos sin página (_cl_sin_pagina)
  sumaban cada uno un grupo «NOT EXISTS o distinto de 1» a la meta_query; con el de experiencias pasadas de
  Inicio eran tres, y cada uno agrega un JOIN sin clave a la tabla de metas. Ahora se excluyen por ID
  (post__not_in), con una consulta liviana por carga: cl_listado_ids_con_meta() y cl_listado_excluir()
  en includes/servicios.php.
1.1.14
* Ayudas del panel (includes/panel-ayuda.php): el «?» con que empiezan los desplegables de ayuda pasa a un
  ícono en círculo (span .cl-ayuda; el estilo está en el CSS de las páginas del panel, en Bricks). La guía rápida
  de «¿Qué ofrecés?» (clhgui) se ve abierta si todavía no hay nada marcado.
* Arreglo: los botones de opción de Bricks se llaman form-field-ID[]; los selectores de clsalc («¿Hasta dónde
  llegás?» → kilómetros) y clfcom (ficha compacta → ocultar Temas) ahora los encuentran.
* Se quita el script de 1.1.13 que mostraba u ocultaba clfpub (no funcionaba; lo hace el CSS de la página 28262).

1.1.13
* Emprendimiento sin página propia (includes/ficha-publica.php): para quien solo ofrece alojamiento y no quiere
  mostrar más que sus cabañas. Se elige en «¿Qué ofrecés?» (campo clfpub → ficha_publica, Sí / No; la pregunta
  se ve solo con Alojamiento y sin Actividades). Con «No»: la dirección del emprendimiento lleva a su primer
  alojamiento (302; si no tiene, 404; la red la sigue viendo), sale de los listados de Emprendimientos e Inicio
  (meta _cl_sin_pagina), no se indexa, {echo:cl_emprendimiento_url} queda vacío y el progreso del panel pide
  solo nombre, localidad, mapa y contacto. Nuevo {echo:cl_emprendimiento_enlace}: el nombre del emprendimiento,
  con enlace solo si tiene página (para la ficha del alojamiento).

1.1.12
* Avisos de cambios: lo importante sigue llegando al momento (fichas nuevas publicadas, ocultar y borrar, altas
  por invitación, cambios de nombre o email del emprendimiento). Los cambios en fichas ya publicadas, volver a
  publicar y duplicar se juntan en un resumen diario a las 20 h (o semanal, o al momento: Herramientas →
  Caminos Locales → «Avisos de cambios», con botón «Mandar el resumen ahora»).

1.1.11
* «Especial para» (Parejas · Familias · Grupos): etiqueta opcional en alojamientos y experiencias. Se marca en
  el panel («Qué tiene» del alojamiento y el formulario de la experiencia, campos clespe / clevep con opciones
  parejas:Parejas…, más un oculto clespx / clevex), filtra en los listados y la ficha la muestra con
  {echo:cl_especial_texto}. No cuenta en el progreso.
* La característica «Ideal para parejas» pasa a «Especial para: Parejas» (una vez) y deja de ofrecerse en «Qué tiene».

1.1.10
* Mi panel, bloque de carga asistida (solo administradores, [cl_panel_admin_emp]): «+ Nueva ficha» crea un
  emprendimiento en borrador a nombre del administrador y abre el panel para completarlo; «Invitar al dueño»
  crea el enlace ligado a esa ficha y lo muestra con «Mandar por WhatsApp»; si la ficha ya es de un emprendedor,
  muestra quién es. Desplegable «Cómo cargar una ficha por alguien» con el procedimiento.

1.1.9
* Invitación para una ficha ya cargada (carga asistida): en Herramientas → Caminos Locales se elige la ficha
  al crear el enlace. Quien lo usa crea su cuenta y la ficha pasa a ser suya, con sus alojamientos,
  experiencias y fotos; no se crea otro emprendimiento. Email y WhatsApp solo se completan si faltaban.
  Mensaje de WhatsApp propio. {echo:cl_inv_emp} completa el nombre del emprendimiento en el formulario.

1.1.8
* «¿Hasta dónde llegás?»: «En toda la región» pasa a «En mi región». Las fichas que lo tenían se
  actualizan solas una vez (opción clp_alcance_118). En Bricks, cambiar la opción del campo clsalc.

1.1.7
* Zona de los servicios: «Aiguá · región Este» y «Región Este» (sin «toda la»).

1.1.6
* Ficha compacta: «Imagen extra (opcional)», vertical 4:5 (afiche o foto), campo ACF imagen_extra
  (field_cl_srv_extra, grupo group_cl_servicio). En el panel, segunda tarjeta del paso Fotos.
* Se puede publicar con la foto principal o con la imagen extra; en una ficha publicada no se puede quitar
  la que queda sola.
* En Bricks: la ventana muestra la imagen antes del mapa (con lightbox); las tarjetas de Servicios locales y
  Prestadores la usan si no hay foto principal.

1.1.5
* {echo:cl_srv_tel} con formato (+598 99 247 249) en las tarjetas de Prestadores.

1.1.4
* «¿Qué ofrecés?»: el admin ve y marca los rubros curados («… (curado, solo admin)», antes de «Otro»).
* {echo:cl_srv_curado}: '1' si la ficha tiene un rubro curado. En Bricks, las tarjetas de Servicios locales y
  Prestadores llevan data-srv-curado y se pintan en verde claro.

1.1.3
* Rubros curados (cl_srv_rubros_curados): «Servicios para emprendimientos» (slug servicios-para-emprendimientos).
  No aparece en «¿Qué ofrecés?», se asigna desde wp-admin y el panel no lo borra al guardar. En el directorio
  público su filtro solo se ve para la red. Ícono propio (pantalla).

1.1.2
* «Ver cómo queda»: «Ocultar de la web» para una ficha publicada (vuelve a borrador, doble toque para
  confirmar, aviso al admin). Se vuelve a publicar con «Publicar» desde Mi panel.
* Servicios locales: al final de los filtros de tipo, «Alojamientos →» y «Experiencias →» (borde punteado):
  no filtran, llevan a esos listados.

1.1.1
* Mapa desde el celular: además del código de «Insertar un mapa», se acepta el enlace de Compartir →
  Copiar enlace de Google Maps (maps.app.goo.gl o google.com/maps/place). Se guarda como mapa con el pin.
* Mi panel: botón «Publicar» junto al chip «Borrador» (cl_pi('puede_publicar'), cl_pi('url_publicar'),
  cl_pi('txt_publicar')). Si falta algo obligatorio, lleva a «Ver cómo queda» con lo que falta.
* «Qué ofrecés»: con Alojamiento o Actividades se avisa que la ficha es completa (antes el selector
  desaparecía sin explicación).
* Tira de pasos del emprendimiento: en el celular arranca mostrando el paso actual.

1.1.0
* Invitaciones de un solo uso (Herramientas → Caminos Locales → «Invitar a sumarse»): enlace por WhatsApp,
  vence a los 14 días y sirve una vez. Alta con nombre, emprendimiento, email, WhatsApp y contraseña repetida;
  entra directo al panel con el emprendimiento en borrador y avisa al admin.
* Servicios locales: el rubro decide si es servicio; ficha compacta o completa a elección; zona («¿Hasta dónde
  llegás?»), si se muestra al público y si se publica el teléfono. Directorio /servicios-locales/ con filtros de
  zona y tipo (íconos), ventana para las fichas compactas y lista de prestadores en el panel. Las fichas compactas
  no salen en los listados de turismo.
* Panel: «Qué ofrecés» pasa a ser el primer paso; la ficha compacta pide solo lo que se muestra (una foto o logo,
  descripción corta, lugar fijo opcional con mapa, idiomas).
* «Invitaciones y servicios (1.1.0)» en Herramientas → Caminos Locales: pasa del staging las páginas y plantillas
  nuevas, con «Revisar» primero y «Volver atrás».

1.0.3
* «Diseño nuevo»: reconoce también la dirección del sitio codificada en los enlaces (por ejemplo, el acceso con
  ?redirect_to=…), así la cabecera ya no figura como «cambió en este sitio».

1.0.2
* «¿Qué hay en tu lugar?» en «Cómo es llegar y estar» del panel: agua potable, sombra, lugar para sentarse, lugar para comer,
  electricidad, señal de celular, wifi y estacionamiento (opcional, no cuenta en el progreso). Se guarda en el campo ACF en_el_lugar.
* Ficha de alojamiento: botón «Escribir por WhatsApp» (como en experiencias).
* «Diseño nuevo (noviembre 2026)» en Herramientas → Caminos Locales: pasa del staging la paleta, las letras, las plantillas y
  las páginas de Bricks, sin tocar lo que cambió en producción después de la copia. Con «Revisar» primero y «Volver atrás».

1.0.1
* Los emprendedores publican sin revisión: «Enviar a revisión» pasa a «Publicar» en la ficha, los alojamientos
  y las experiencias; el cambio de nombre y de email se aplica directo. Al admin le llega un correo con cada
  publicación y cada cambio, como antes.
* Ajuste «Revisar antes de publicar» en Herramientas → Caminos Locales (apagado), para volver al flujo con revisión.
* Lo que estaba «En revisión» se puede publicar desde el panel.

1.0.0
* Primera versión: los 16 snippets «CL – …» pasan a ser módulos del plugin, con el mismo código.
* Diagnóstico en Herramientas → Caminos Locales (módulos, dependencias, seguridad, caché).
* Actualizaciones desde GitHub (AleY9/caminos-locales-plataforma).
