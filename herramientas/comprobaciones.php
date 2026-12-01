<?php
/*
 * Comprobaciones que corre datos-estructurados.php al final, escriba o no:
 * - cada precio de una página de producto coincide en sus tarjetas, su JSON-LD, su H1, sus meta, el menú de todas
 *   las páginas, la portada y llms.txt;
 * - todo enlace interno, imagen, hoja y script lleva a un archivo que existe, y todo #ancla a un id que existe;
 * - cada enlace de llms.txt lleva a una página publicada.
 */

function precioTexto(float $p): string
{
    return '$' . (floor($p) == $p ? number_format($p, 0, ',', '.') : number_format($p, 2, ',', '.'));
}

function precioNumero(string $s): float
{
    return (float) str_replace(['.', ','], ['', '.'], $s);
}

function destino(string $href): ?string
{
    $href = preg_replace('/[?#].*$/', '', $href);
    if ($href === '' || $href === './' || $href === '/') {
        return 'index.html';
    }
    $href = ltrim($href, '/');
    if (is_file(RAIZ . '/' . $href)) {
        return $href;
    }
    if (is_file(RAIZ . '/' . $href . '.html')) {
        return $href . '.html';
    }
    return null;
}

function comprobarTodo(array &$problemas): void
{
    $html = [];
    foreach (glob(RAIZ . '/*.html') as $ruta) {
        $html[basename($ruta)] = file_get_contents($ruta);
    }
    $llms = is_file(RAIZ . '/llms.txt') ? file_get_contents(RAIZ . '/llms.txt') : '';
    if ($llms === '') {
        $problemas[] = 'llms.txt: no existe';
    }

    foreach (PAGINAS as $archivo => $cfg) {
        if (!isset($cfg['producto'], $html[$archivo])) {
            continue;
        }
        $h = $html[$archivo];
        $ruta = $cfg['ruta'];

        preg_match_all('#<p class="plan-precio"><strong>\$([\d.,]+)</strong><span>al (año|mes)</span></p>#', $h, $t, PREG_SET_ORDER);
        if (!$t) {
            $problemas[] = "$archivo: no encontré las tarjetas de precio";
            continue;
        }
        $tarjetas = array_map(fn($x) => precioNumero($x[1]), $t);
        $unidad = $t[0][2];
        $codigo = $unidad === 'año' ? 'ANN' : 'MON';
        $minimo = min($tarjetas);

        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $h, $j);
        $producto = null;
        foreach ($j[1] as $bloque) {
            $d = json_decode($bloque, true);
            foreach ($d['@graph'] ?? [$d] as $n) {
                if (($n['@type'] ?? '') === 'Product') {
                    $producto = $n;
                }
            }
        }
        if ($producto === null) {
            continue;
        }
        $ofertas = $producto['offers']['offers'] ?? [$producto['offers']];
        $preciosLd = array_map(fn($o) => (float) $o['price'], $ofertas);

        foreach ($tarjetas as $p) {
            if (!in_array($p, $preciosLd, true)) {
                $problemas[] = "$archivo: la tarjeta de " . precioTexto($p) . ' no está en las ofertas del JSON-LD';
            }
        }
        preg_match('#<main.*</main>#s', $h, $cuerpo);
        $visible = texto($cuerpo[0] ?? '');
        foreach ($ofertas as $o) {
            if (!str_contains($visible, precioTexto((float) $o['price']))) {
                $problemas[] = "$archivo: la oferta «{$o['name']}» (" . precioTexto((float) $o['price']) . ') no se ve en la página';
            }
            if (($o['priceSpecification']['unitCode'] ?? $codigo) !== $codigo) {
                $problemas[] = "$archivo: la oferta «{$o['name']}» no va «al {$unidad}» como las tarjetas";
            }
        }
        if (isset($producto['offers']['lowPrice'])) {
            if ((float) $producto['offers']['lowPrice'] !== min($preciosLd) || (float) $producto['offers']['highPrice'] !== max($preciosLd)) {
                $problemas[] = "$archivo: lowPrice/highPrice no son el mínimo y el máximo de las ofertas";
            }
            if ((int) $producto['offers']['offerCount'] !== count($ofertas)) {
                $problemas[] = "$archivo: offerCount no es el número de ofertas";
            }
        }

        $m = precioTexto($minimo);
        preg_match('#<h1>(.*?)</h1>#s', $h, $h1);
        if (!str_contains(texto($h1[1] ?? ''), $m)) {
            $problemas[] = "$archivo: el H1 no muestra el precio más bajo, $m";
        }
        preg_match_all('#<(?:title)>([^<]*)</title>|<meta (?:name|property)="(?:description|og:description|twitter:description|og:title|twitter:title)" content="([^"]*)"#', $h, $meta, PREG_SET_ORDER);
        foreach ($meta as $x) {
            $s = html_entity_decode(($x[1] ?? '') . ($x[2] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match_all('/\$([\d.,]+)/', $s, $ps)) {
                foreach ($ps[1] as $p) {
                    if (precioNumero(rtrim($p, '.,')) !== $minimo) {
                        $problemas[] = "$archivo: una meta o el título dice \$$p y el precio más bajo es $m: «" . mb_substr($s, 0, 70) . '…»';
                    }
                }
            }
        }

        foreach ($html as $otro => $oh) {
            if (preg_match('#<a class="producto-fila[^"]*" href="/?' . preg_quote($ruta, '#') . '">.*?<em>(?:desde )?\$([\d.,]+)/(año|mes)</em>#s', $oh, $fila)) {
                if (precioNumero($fila[1]) !== $minimo || $fila[2] !== $unidad) {
                    $problemas[] = "$otro: el menú dice \${$fila[1]}/{$fila[2]} para $ruta, y es $m al $unidad";
                }
            } elseif (str_contains($oh, 'class="producto-fila')) {
                $problemas[] = "$otro: el menú no tiene la fila de $ruta";
            }
        }
        if (!str_contains($html['index.html'], "<strong>$m</strong> al $unidad")) {
            $problemas[] = "index.html: la tarjeta de $ruta no dice «$m al {$unidad}»";
        }

        $linea = '';
        foreach (explode("\n", $llms) as $l) {
            if (str_contains($l, URL_SITIO . $ruta . ')')) {
                $linea = $l;
            }
        }
        if ($linea === '') {
            $problemas[] = "llms.txt: no enlaza a $ruta";
        } else {
            foreach ($tarjetas as $p) {
                if (!str_contains($linea, precioTexto($p))) {
                    $problemas[] = "llms.txt: la línea de $ruta no tiene el precio " . precioTexto($p);
                }
            }
        }
    }

    foreach ($html as $archivo => $h) {
        $ids = [];
        preg_match_all('#\sid="([^"]+)"#', $h, $i);
        $ids[$archivo] = $i[1];
        preg_match_all('#\s(?:href|src)="([^"]*)"#', $h, $refs);
        foreach (array_unique($refs[1]) as $ref) {
            if (preg_match('#^(https?:|mailto:|tel:|data:|//)#', $ref)) {
                continue;
            }
            $ancla = str_contains($ref, '#') ? substr($ref, strpos($ref, '#') + 1) : '';
            $objetivo = str_starts_with($ref, '#') ? $archivo : destino($ref);
            if ($objetivo === null) {
                $problemas[] = "$archivo: enlace roto «{$ref}»";
                continue;
            }
            if ($ancla !== '' && isset($html[$objetivo])) {
                preg_match_all('#\sid="([^"]+)"#', $html[$objetivo], $io);
                if (!in_array($ancla, $io[1], true)) {
                    $problemas[] = "$archivo: «{$ref}» apunta a un #$ancla que no existe en $objetivo";
                }
            }
        }
    }

    preg_match_all('#\]\((https://sysdevup\.com/[^)]*)\)#', $llms, $enl);
    foreach ($enl[1] as $u) {
        if (destino(substr($u, strlen(URL_SITIO))) === null) {
            $problemas[] = "llms.txt: enlace roto $u";
        }
    }
}
