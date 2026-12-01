<?php
/*
 * Datos estructurados del sitio: una sola fuente para el JSON-LD de todas las páginas.
 *
 *   C:\php\php.exe herramientas/datos-estructurados.php              reescribe el JSON-LD y el lastmod del sitemap
 *   C:\php\php.exe herramientas/datos-estructurados.php --comprobar  no escribe nada: dice qué está desactualizado o roto
 *
 * Qué sale de dónde:
 * - La organización y el sitio salen de ORGANIZACION y SITIO, más abajo: son iguales en todas las páginas.
 * - El nodo del producto (Product, con sus ofertas y precios) se edita A MANO en el HTML de su página; el script
 *   solo le pone su @id, su categoría, su público y la referencia a la organización. Al cambiar un precio, se cambia
 *   ahí y en las tarjetas; --comprobar avisa si no coinciden.
 * - Las preguntas frecuentes (FAQPage) se leen de los <details> visibles de la página: nunca se escriben a mano.
 * - El nombre de la miga sale de la miga visible; el nombre y la descripción de la página, de <title> y de la meta.
 * - dateModified es la fecha de hoy si la página cambió respecto del último commit; si no, se conserva.
 *
 * Este directorio está en .assetsignore: no se publica.
 */

const RAIZ = __DIR__ . '/..';
const URL_SITIO = 'https://sysdevup.com/';
const ID_ORG = URL_SITIO . '#organizacion';
const ID_SITIO = URL_SITIO . '#sitio';

const ORGANIZACION = [
    '@type' => 'ProfessionalService',
    '@id' => ID_ORG,
    'name' => 'SysDevUp',
    'url' => URL_SITIO,
    'logo' => URL_SITIO . 'media/img/logo.png',
    'image' => URL_SITIO . 'media/img/compartir-inicio.jpg',
    'description' => 'Facturación electrónica, inventarios, contabilidad, software para consultorios y para servicio técnico, y automatización de procesos en Ecuador.',
    'telephone' => '+593999823447',
    'email' => 'soporte@sysdevup.com',
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => 'Quito',
        'addressRegion' => 'Pichincha',
        'addressCountry' => 'EC',
    ],
    'areaServed' => ['@type' => 'Country', 'name' => 'Ecuador'],
    'contactPoint' => [
        [
            '@type' => 'ContactPoint',
            'contactType' => 'ventas',
            'telephone' => '+593999823447',
            'availableLanguage' => ['es'],
        ],
        [
            '@type' => 'ContactPoint',
            'contactType' => 'soporte técnico',
            'telephone' => '+593999823447',
            'email' => 'soporte@sysdevup.com',
            'availableLanguage' => ['es'],
        ],
    ],
    'sameAs' => [
        'https://www.facebook.com/profile.php?id=61591653293172',
        'https://www.tiktok.com/@sysdevup',
    ],
    'knowsAbout' => [
        'Facturación electrónica en Ecuador',
        'Control de inventarios para negocios',
        'Contabilidad para empresas obligadas a llevarla',
        'Software para empresas de servicio técnico y talleres',
        'Automatización de procesos',
        'Software para consultorios médicos',
    ],
    'hasOfferCatalog' => [
        '@type' => 'OfferCatalog',
        'name' => 'Servicios de SysDevUp',
        'itemListElement' => [
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Facturación electrónica', 'url' => URL_SITIO . 'facturacion-electronica']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Control de inventarios', 'url' => URL_SITIO . 'control-de-inventarios']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Sistema contable', 'url' => URL_SITIO . 'sistema-contable']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Software para consultorios médicos', 'url' => URL_SITIO . 'software-para-consultorios-medicos']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Software para servicio técnico y talleres', 'url' => URL_SITIO . 'software-para-servicio-tecnico']],
            ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Automatización de procesos', 'url' => URL_SITIO . 'automatizacion-de-procesos']],
        ],
    ],
];

const SITIO = [
    '@type' => 'WebSite',
    '@id' => ID_SITIO,
    'url' => URL_SITIO,
    'name' => 'SysDevUp',
    'inLanguage' => 'es-EC',
    'publisher' => ['@id' => ID_ORG],
];

/*
 * Páginas que se publican pero no van en el sitemap ni llevan JSON-LD. 404.html es la que sirve el Worker cuando una
 * ruta no existe (not_found_handling en wrangler.jsonc): lleva noindex y sus enlaces empiezan con «/», porque se
 * sirve en cualquier ruta, también en una anidada como /guias/algo.
 */
const SIN_DATOS = ['404.html'];

/*
 * Cada página publicada. 'tipo' es el tipo de su WebPage; 'producto' existe solo en las páginas que venden un
 * producto con planes, y su nodo Product tiene que estar ya en el HTML.
 */
const PAGINAS = [
    'index.html' => ['ruta' => '', 'tipo' => 'WebPage'],
    'facturacion-electronica.html' => [
        'ruta' => 'facturacion-electronica', 'tipo' => 'WebPage',
        'producto' => [
            'categoria' => 'Software de facturación electrónica',
            'publico' => 'Negocios en Ecuador que emiten comprobantes electrónicos del SRI: comercios, profesionales y negocios RIMPE',
        ],
    ],
    'control-de-inventarios.html' => [
        'ruta' => 'control-de-inventarios', 'tipo' => 'WebPage',
        'producto' => [
            'categoria' => 'Software de control de inventarios',
            'publico' => 'Negocios en Ecuador con mercadería y bodegas',
        ],
    ],
    'sistema-contable.html' => [
        'ruta' => 'sistema-contable', 'tipo' => 'WebPage',
        'producto' => [
            'categoria' => 'Software de contabilidad',
            'publico' => 'Empresas y personas obligadas a llevar contabilidad en Ecuador, y su contador',
        ],
    ],
    'software-para-consultorios-medicos.html' => [
        'ruta' => 'software-para-consultorios-medicos', 'tipo' => 'WebPage',
        'producto' => [
            'categoria' => 'Software para consultorios médicos',
            'publico' => 'Profesionales de la salud, consultorios y centros médicos en Ecuador',
        ],
    ],
    'software-para-servicio-tecnico.html' => [
        'ruta' => 'software-para-servicio-tecnico', 'tipo' => 'WebPage',
        'producto' => [
            'categoria' => 'Software para servicio técnico',
            'publico' => 'Empresas de servicio técnico y talleres en Ecuador, con técnicos a domicilio o en el local',
        ],
    ],
    'automatizacion-de-procesos.html' => [
        'ruta' => 'automatizacion-de-procesos', 'tipo' => 'WebPage',
        'servicio' => [
            'nombre' => 'Automatización de procesos',
            'descripcion' => 'Flujos que hacen solas las tareas repetitivas de un negocio —recordatorios, avisos y datos que pasan entre herramientas— con Make, n8n u otras plataformas. Se cotiza por proyecto.',
            'publico' => 'Negocios en Ecuador con tareas que se repiten entre varias herramientas',
        ],
    ],
    'sobre-sysdevup.html' => ['ruta' => 'sobre-sysdevup', 'tipo' => 'AboutPage'],
    'guias.html' => ['ruta' => 'guias', 'tipo' => 'CollectionPage', 'lista' => true],
    'guia-facturacion-electronica-ecuador.html' => ['ruta' => 'guia-facturacion-electronica-ecuador', 'tipo' => 'WebPage', 'articulo' => '2026-11-30'],
    'guia-comprobantes-electronicos-sri.html' => ['ruta' => 'guia-comprobantes-electronicos-sri', 'tipo' => 'WebPage', 'articulo' => '2026-11-30'],
    'guia-facturacion-electronica-rimpe.html' => ['ruta' => 'guia-facturacion-electronica-rimpe', 'tipo' => 'WebPage', 'articulo' => '2026-11-30'],
    'guia-como-elegir-sistema-de-facturacion.html' => ['ruta' => 'guia-como-elegir-sistema-de-facturacion', 'tipo' => 'WebPage', 'articulo' => '2026-11-30'],
    'guia-control-de-inventario.html' => ['ruta' => 'guia-control-de-inventario', 'tipo' => 'WebPage', 'articulo' => '2026-11-30'],
    'politica-de-privacidad.html' => ['ruta' => 'politica-de-privacidad', 'tipo' => 'WebPage'],
    'terminos-y-condiciones.html' => ['ruta' => 'terminos-y-condiciones', 'tipo' => 'WebPage'],
];

$comprobar = in_array('--comprobar', $argv, true);
$problemas = [];
$hoy = date('Y-m-d');
$fechas = [];

function texto(string $html): string
{
    $html = preg_replace('#<svg\b.*?</svg>#s', '', $html);
    $html = preg_replace('#<br\s*/?>#i', ' ', $html);
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

function bloques(string $html): array
{
    preg_match_all('#[ \t]*<script type="application/ld\+json">(.*?)</script>[ \t]*\r?\n?#s', $html, $m, PREG_OFFSET_CAPTURE);
    $salida = [];
    foreach ($m[0] as $i => $completo) {
        $salida[] = ['texto' => $completo[0], 'pos' => $completo[1], 'json' => $m[1][$i][0]];
    }
    return $salida;
}

function nodos(array $bloques, array &$problemas, string $archivo): array
{
    $nodos = [];
    foreach ($bloques as $b) {
        $d = json_decode($b['json'], true);
        if (!is_array($d)) {
            $problemas[] = "$archivo: un bloque JSON-LD no se puede leer (" . json_last_error_msg() . ')';
            continue;
        }
        foreach ($d['@graph'] ?? [$d] as $n) {
            unset($n['@context']);
            $nodos[] = $n;
        }
    }
    return $nodos;
}

function preguntas(string $html): array
{
    preg_match_all('#<details>\s*<summary>(.*?)</summary>(.*?)</details>#s', $html, $m, PREG_SET_ORDER);
    $salida = [];
    foreach ($m as $p) {
        $salida[] = [
            '@type' => 'Question',
            'name' => texto($p[1]),
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => texto($p[2])],
        ];
    }
    return $salida;
}

function ordenar(array $nodo, array $orden): array
{
    $salida = [];
    foreach ($orden as $k) {
        if (array_key_exists($k, $nodo)) {
            $salida[$k] = $nodo[$k];
        }
    }
    return $salida + $nodo;
}

function generar(string $archivo, array $cfg, string $html, string $fecha, array &$problemas): array
{
    $url = URL_SITIO . $cfg['ruta'];
    $previos = nodos(bloques($html), $problemas, $archivo);

    preg_match('#<title>(.*?)</title>#s', $html, $t);
    preg_match('#<meta name="description" content="([^"]*)"#', $html, $d);
    preg_match('#<meta property="og:image" content="([^"]*)"#', $html, $img);
    preg_match('#<nav class="migas"[^>]*>(.*?)<span aria-current="page">(.*?)</span>#s', $html, $miga);
    $migas = [];
    if (!empty($miga[2])) {
        preg_match_all('#<a href="([^"]*)">(.*?)</a>#s', $miga[1], $enlaces, PREG_SET_ORDER);
        foreach ($enlaces as $e) {
            $migas[] = [texto($e[2]), URL_SITIO . (in_array($e[1], ['./', '/', ''], true) ? '' : ltrim($e[1], '/'))];
        }
        $migas[] = [texto($miga[2]), $url];
    }

    $pagina = [
        '@type' => $cfg['tipo'],
        '@id' => $url . '#pagina',
        'url' => $url,
        'name' => texto($t[1] ?? ''),
        'description' => html_entity_decode($d[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        'inLanguage' => 'es-EC',
        'isPartOf' => ['@id' => ID_SITIO],
    ];
    if (!empty($img[1])) {
        $pagina['primaryImageOfPage'] = ['@type' => 'ImageObject', 'url' => $img[1]];
    }
    $pagina['dateModified'] = $fecha;

    $grafo = [ORGANIZACION, SITIO];

    if (isset($cfg['producto'])) {
        $producto = null;
        foreach ($previos as $n) {
            if (($n['@type'] ?? '') === 'Product') {
                $producto = $n;
            }
        }
        if ($producto === null) {
            $problemas[] = "$archivo: no tiene nodo Product en el HTML";
        } else {
            $producto['@id'] = $url . '#producto';
            $producto['additionalType'] = 'https://schema.org/SoftwareApplication';
            $producto['category'] = $cfg['producto']['categoria'];
            $producto['brand'] = ['@id' => ID_ORG];
            $producto['manufacturer'] = ['@id' => ID_ORG];
            $producto['audience'] = ['@type' => 'BusinessAudience', 'audienceType' => $cfg['producto']['publico']];
            $producto['url'] = $url;
            $producto = ordenar($producto, ['@type', '@id', 'additionalType', 'name', 'description', 'category', 'brand', 'manufacturer', 'audience', 'image', 'url', 'offers']);
            $pagina['mainEntity'] = ['@id' => $url . '#producto'];
        }
    } elseif (isset($cfg['servicio'])) {
        $principal = [
            '@type' => 'Service',
            '@id' => $url . '#servicio',
            'name' => $cfg['servicio']['nombre'],
            'serviceType' => $cfg['servicio']['nombre'],
            'description' => $cfg['servicio']['descripcion'],
            'provider' => ['@id' => ID_ORG],
            'areaServed' => ['@type' => 'Country', 'name' => 'Ecuador'],
            'audience' => ['@type' => 'BusinessAudience', 'audienceType' => $cfg['servicio']['publico']],
            'url' => $url,
        ];
        $pagina['mainEntity'] = ['@id' => $url . '#servicio'];
    } elseif (isset($cfg['articulo'])) {
        preg_match('#<h1>(.*?)</h1>#s', $html, $h1);
        $principal = [
            '@type' => 'Article',
            '@id' => $url . '#articulo',
            'headline' => texto($h1[1] ?? ''),
            'description' => $pagina['description'],
            'inLanguage' => 'es-EC',
            'author' => ['@id' => ID_ORG],
            'publisher' => ['@id' => ID_ORG],
            'datePublished' => $cfg['articulo'] . 'T00:00:00-05:00',
            'dateModified' => $fecha . 'T00:00:00-05:00',
            'mainEntityOfPage' => ['@id' => $url . '#pagina'],
        ];
        if (!empty($img[1])) {
            $principal['image'] = $img[1];
        }
        $pagina['mainEntity'] = ['@id' => $url . '#articulo'];
    } elseif (!empty($cfg['lista'])) {
        preg_match_all('#<h2><a href="([^"]+)">(.*?)</a></h2>#s', $html, $items, PREG_SET_ORDER);
        $principal = [
            '@type' => 'ItemList',
            '@id' => $url . '#lista',
            'itemListElement' => array_map(fn($i, $n) => [
                '@type' => 'ListItem', 'position' => $n + 1, 'name' => texto($i[2]), 'url' => URL_SITIO . $i[1],
            ], $items, array_keys($items)),
        ];
        $pagina['about'] = ['@id' => ID_ORG];
        $pagina['mainEntity'] = ['@id' => $url . '#lista'];
    } else {
        $pagina['about'] = ['@id' => ID_ORG];
    }

    if ($migas) {
        $pagina['breadcrumb'] = ['@id' => $url . '#migas'];
    }
    $grafo[] = $pagina;
    if (isset($producto)) {
        $grafo[] = $producto;
    }
    if (isset($principal)) {
        $grafo[] = $principal;
    }

    if ($migas) {
        $grafo[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $url . '#migas',
            'itemListElement' => array_map(fn($m, $n) => [
                '@type' => 'ListItem', 'position' => $n + 1, 'name' => $m[0], 'item' => $m[1],
            ], $migas, array_keys($migas)),
        ];
    }

    $faq = preguntas($html);
    if ($faq) {
        $grafo[] = [
            '@type' => 'FAQPage',
            '@id' => $url . '#preguntas',
            'isPartOf' => ['@id' => $url . '#pagina'],
            'inLanguage' => 'es-EC',
            'mainEntity' => $faq,
        ];
    }

    return ['@context' => 'https://schema.org', '@graph' => $grafo];
}

function reescribir(string $html, array $ld): string
{
    $eol = str_contains($html, "\r\n") ? "\r\n" : "\n";
    $json = json_encode($ld, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $json = str_replace('</', '<\/', $json);
    $lineas = array_map(fn($l) => '    ' . $l, explode("\n", $json));
    $bloque = '    <script type="application/ld+json">' . $eol . implode($eol, $lineas) . $eol . '    </script>' . $eol;

    foreach (array_reverse(bloques($html)) as $b) {
        $html = substr($html, 0, $b['pos']) . substr($html, $b['pos'] + strlen($b['texto']));
    }
    $pos = strpos($html, '</head>');
    return substr($html, 0, $pos) . $bloque . substr($html, $pos);
}

function fechaPrevia(string $html, string $archivo): string
{
    if (preg_match('#"dateModified": "(\d{4}-\d{2}-\d{2})"#', $html, $m)) {
        return $m[1];
    }
    $f = trim((string) shell_exec('git -C ' . escapeshellarg(RAIZ) . ' log -1 --format=%cs -- ' . escapeshellarg($archivo)));
    return $f !== '' ? $f : date('Y-m-d');
}

function enCommit(string $archivo): ?string
{
    $c = shell_exec('git -C ' . escapeshellarg(RAIZ) . ' show HEAD:' . escapeshellarg($archivo) . ' 2>NUL');
    return $c === null ? null : str_replace("\r\n", "\n", $c);
}

foreach (PAGINAS as $archivo => $cfg) {
    $ruta = RAIZ . '/' . $archivo;
    if (!is_file($ruta)) {
        $problemas[] = "$archivo: está en PAGINAS pero no existe";
        continue;
    }
    $html = file_get_contents($ruta);

    $fecha = fechaPrevia($html, $archivo);
    $nuevo = reescribir($html, generar($archivo, $cfg, $html, $fecha, $problemas));
    if (str_replace("\r\n", "\n", $nuevo) !== enCommit($archivo) && $fecha !== $hoy) {
        $fecha = $hoy;
        $nuevo = reescribir($html, generar($archivo, $cfg, $html, $fecha, $problemas));
    }
    $fechas[URL_SITIO . $cfg['ruta']] = $fecha;

    if ($nuevo !== $html) {
        if ($comprobar) {
            $problemas[] = "$archivo: su JSON-LD está desactualizado (corre el script sin --comprobar)";
        } else {
            file_put_contents($ruta, $nuevo);
            echo "escrito: $archivo ($fecha)\n";
        }
    }
}

foreach (glob(RAIZ . '/*.html') as $ruta) {
    if (in_array(basename($ruta), SIN_DATOS, true)) {
        $h = file_get_contents($ruta);
        if (!str_contains($h, '<meta name="robots" content="noindex">')) {
            $problemas[] = basename($ruta) . ': le falta el noindex';
        }
        if (preg_match('#\s(?:href|src)="(?!/|https?:|mailto:|tel:|\#)[^"]*"#', $h, $rel)) {
            $problemas[] = basename($ruta) . ": enlace relativo {$rel[0]}; aquí todos empiezan con «/»";
        }
    } elseif (!isset(PAGINAS[basename($ruta)])) {
        $problemas[] = basename($ruta) . ': página sin entrada en PAGINAS';
    }
}

$mapa = file_get_contents(RAIZ . '/sitemap.xml');
$mapaNuevo = preg_replace_callback('#(<loc>([^<]+)</loc>\s*<lastmod>)(\d{4}-\d{2}-\d{2})(</lastmod>)#',
    fn($m) => $m[1] . ($fechas[$m[2]] ?? $m[3]) . $m[4], $mapa);
foreach ($fechas as $url => $f) {
    if (!str_contains($mapa, "<loc>$url</loc>")) {
        $problemas[] = "sitemap.xml: falta $url";
    }
}
if ($mapaNuevo !== $mapa) {
    if ($comprobar) {
        $problemas[] = 'sitemap.xml: algún lastmod no coincide con el dateModified de su página';
    } else {
        file_put_contents(RAIZ . '/sitemap.xml', $mapaNuevo);
        echo "escrito: sitemap.xml\n";
    }
}

require __DIR__ . '/comprobaciones.php';
comprobarTodo($problemas);

if ($problemas) {
    echo "\nPROBLEMAS:\n - " . implode("\n - ", $problemas) . "\n";
    exit(1);
}
echo "\nTodo coincide.\n";
