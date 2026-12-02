# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

Cada página tiene su propio público, con una misma identidad visual (decidido por el usuario el 2026-11-21).

- **La portada presenta a SysDevUp**: a cualquier negocio ecuatoriano que llega sin saber todavía qué necesita.
- **Cada página de producto le habla a su cliente**:
  - **Facturación electrónica**: negocios que tienen que emitir comprobantes del SRI (comercios, profesionales, negocios RIMPE), muchas veces sin personal técnico y decidiendo solos.
  - **Control de inventarios**: negocios con mercadería y bodegas.
  - **Sistema contable**: empresas y personas obligadas a llevar contabilidad, y su contador.
  - **Consultorios médicos**: profesionales de la salud y centros médicos.
  - **Servicio técnico**: empresas de servicio técnico y talleres con técnicos en la calle.
  - **Automatización de procesos** (desde el 2026-11-30): negocios con tareas que se repiten entre varias herramientas.
- **«Sobre SysDevUp»** (`/sobre-sysdevup`) dice quién es la marca, qué hace, cómo trabaja, lo que no es, y reúne el contacto (`#contacto`).
- **Las guías** (`/guias` y cinco `guia-*`) le hablan a quien todavía no busca un sistema sino una respuesta: cómo funciona la facturación electrónica, los comprobantes del SRI, el RIMPE, cómo elegir un sistema y el control de inventario.
- Llegan por buscadores, redes o recomendación, y deciden conversando por WhatsApp.

## Product Purpose

SysDevUp es un sistema web de gestión para negocios en Ecuador (sistema.sysdevup.com). Tiene:
- facturación electrónica del SRI: facturas, notas de crédito, notas de débito, retenciones y guías de remisión;
- control de inventarios;
- contabilidad;
- módulos por oficio: consultorios médicos y servicio técnico;
- además, automatización de procesos como servicio.

El sitio sirve para que el visitante entienda qué le sirve a él, vea el precio y escriba por WhatsApp.

## Positioning

- **Todo en un sistema, por módulos.** El cliente puede empezar con un módulo e ir sumando otros que ya están conectados, o empezar con todos: él decide. Los módulos comparten los datos:
  - la factura sale de la orden o de la consulta;
  - la factura autorizada descuenta el inventario;
  - los asientos contables salen de las facturas y de las compras.
- **Acompañamiento humano.** Detrás del sistema hay personas que atienden por WhatsApp, ayudan a empezar y a usarlo. Lema actual: «Te acompañamos en cada paso, no solo te entregamos el sistema».

## Operating Context

- Para emitir comprobantes hace falta una **firma electrónica** vigente, que emite una entidad certificadora. No está incluida en ningún plan; SysDevUp orienta a quien no la tiene.
- El sistema funciona en el navegador, en computadora, tablet o celular, sin instalar nada.
- **El único canal de venta es WhatsApp**: +593 99 982 3447, con el mensaje ya escrito según el plan. «Acceder al sistema» lleva a sistema.sysdevup.com y es para quien ya es cliente.
- **Contacto publicado** (decidido el 2026-11-30): además de WhatsApp y el teléfono, el correo `soporte@sysdevup.com` (Cloudflare Email Routing lo reenvía al buzón del usuario) y los perfiles de Facebook (`profile.php?id=61591653293172`) y TikTok (`@sysdevup`), que son el `sameAs` del JSON-LD. Van en el pie de todas las páginas y en «Sobre SysDevUp».
- **Cómo se cobra cada producto:**
  - al año: facturación (desde $19), inventarios (desde $0) y contabilidad ($199);
  - al mes: consultorios (desde $39,99) y servicio técnico (desde $35);
  - automatización de procesos: se cotiza por proyecto, sin precio publicado.
- **Los precios publicados son finales**: SysDevUp factura con IVA 0 %, así que nunca se les agrega «+ IVA».
- **Las cifras del sitio deben coincidir con los planes del sistema en producción.** Se leen de ahí antes de publicar un cambio. Viven también en el JSON-LD de cada página y en `llms.txt`.
- **Los planes de facturación tienen las mismas funciones** (decidido el 2026-11-30): las tarjetas solo distinguen lo que de verdad cambia —documentos, productos, establecimientos, puntos de emisión, usuarios (1, 4, 6 y 10), el correo desde la dirección de la empresa (desde Negocio) y el acompañamiento—. Los usuarios los fija SysDevUp en cada empresa (`emp_max_usuarios`) según esa escala.

## Capabilities and Constraints

- **Lo que ya no se ofrece:**
  - páginas web, desde el 2026-11-03;
  - sistemas a medida, desde el 2026-11-21. La automatización de procesos sí se ofrece, con página propia desde el 2026-11-30, y la página dice expresamente que no es desarrollo a medida.

  La atención por WhatsApp con IA existe, pero no va en el sitio, por decisión del usuario.
- **Técnica:**
  - HTML y CSS estáticos, sin compilación, una página por producto y URL sin `.html`;
  - el JS solo maneja el menú y las animaciones de entrada;
  - se publica con `git push` y lo sirve un Worker de Cloudflare que sube todo el repositorio (lo que no debe publicarse va en `.assetsignore`);
  - el CSS va sin comentarios;
  - el JSON-LD de todas las páginas lo genera `herramientas/datos-estructurados.php` (no se publica): la organización sale de una sola definición y las preguntas frecuentes, de los `<details>` visibles. Se corre antes de cada commit, y `--comprobar` revisa precios, enlaces, anclas y `llms.txt`.
- **Texto:**
  - español de Ecuador, de tú, nunca con voseo;
  - vender sin que parezca venta: «ya lo tenemos», sin urgencias ni el plazo del SRI como amenaza.
- **Lo que el sitio no puede afirmar:**
  - una certificación o autorización del SRI;
  - cifras de clientes, de comprobantes o de calificaciones;
  - testimonios;
  - descuentos tachados que no existan;
  - una afirmación normativa sin fuente: lo que las guías dicen del SRI y del RIMPE sale de la ficha técnica 2.34, la LRTI (texto del SRI al 20 de junio de 2023), su reglamento y las resoluciones NAC-DGERCGC25-00000014 y -00000017, y cada guía las enlaza. Cuando cambie la norma, se revisan.
- **Datos que no se publican:**
  - el RUC de SysDevUp;
  - el nombre de quien está detrás: la experiencia se dice sin nombres.

  **Excepción decidida por el usuario el 2026-11-21:** la política de privacidad identifica al responsable del tratamiento con su nombre y su RUC, como pide la ley de protección de datos.

  **SysDevUp no es un nombre comercial registrado** (decidido el 2026-12-01): el usuario solo tiene su RUC. El sitio no dice en ninguna parte que SysDevUp sea un nombre comercial; la política de privacidad da el nombre y el RUC, y con eso basta.

## Brand Commitments

- Nombre: SysDevUp, dominio sysdevup.com.
- Logo: el isotipo de tres rombos, en `media/img/logo.png` y `media/img/logo_blanco.png`.
- Voz: cálida, concreta y honesta sobre los límites de cada plan.
- La portada y las páginas de producto comparten una misma identidad visual.
- Referencias que el usuario hizo vinculantes el 2026-11-21:
  - la dirección visual de es.siteground.com, como orientación y no como copia;
  - ilustraciones propias, ni capturas del sistema ni fotos.

## Evidence on Hand

- **Experiencia:** más de 10 años del equipo haciendo software para empresas (confirmado por el usuario el 2026-11-21; se dice sin nombres).
- **El producto existe y está en producción**, con las funciones, los planes, los cupos y las preguntas frecuentes que describe cada página.
- **Imágenes propias:**
  - los dibujos de cada producto, en `media/img/hero-*.svg`;
  - los íconos de servicio, en `media/img/servicio-*.svg`;
  - las imágenes para compartir, en `media/img/compartir-*.jpg`.
- **No hay todavía, y no se inventa:** testimonios, logos de clientes, calificaciones, cantidad de clientes ni de comprobantes emitidos. Cuando haya clientes que acepten aparecer con nombre y negocio, se agregan.

## Product Principles

1. **Empieza con un módulo y crece conectado.** Cada producto se muestra con lo que comparte con los demás.
2. **Hay personas detrás del sistema.** El acompañamiento por WhatsApp es parte del producto, no una nota al pie.
3. **Claro antes que llamativo.** Precio, cupos y límites a la vista, y ninguna afirmación que no se pueda respaldar.
4. **Hablar el idioma de cada oficio.** Cada página nombra el trabajo diario de su cliente, no funciones genéricas.
