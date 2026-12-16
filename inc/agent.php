<?php
/**
 * Preparación para agentes de IA:
 * - Markdown cuando se pide Accept: text/markdown
 * - Servidor MCP de solo lectura (/wp-json/almada/v1/mcp) y su Server Card
 * - Content-Signal en robots.txt
 * - Organization completo (teléfono y dirección) en el esquema de AIOSEO
 * - Página de términos y condiciones, y alias /about/ y /terms/
 */
if (!defined('ABSPATH')) exit;

define('ALMADA_AGENT_VERSION', '1.0.0');
define('ALMADA_TERMS_SLUG', 'terminos-y-condiciones');
define('ALMADA_MCP_PROTOCOL', '2025-06-18');

/* ------------------------------------------------------------------ */
/* Datos compartidos                                                   */
/* ------------------------------------------------------------------ */

function almada_postal_address() {
    return array(
        '@type'           => 'PostalAddress',
        'addressLocality' => 'Ciudad Autónoma de Buenos Aires',
        'addressRegion'   => 'CABA',
        'addressCountry'  => 'AR',
    );
}

function almada_contact_data() {
    return array(
        'name'         => ALMADA_NAME . ' — Abogado',
        'url'          => home_url('/'),
        'telephone'    => '+5491148702560',
        'whatsapp'     => 'https://wa.me/' . ALMADA_WA,
        'email'        => ALMADA_MAIL,
        'linkedin'     => ALMADA_LINKEDIN,
        'area_served'  => 'Ciudad Autónoma de Buenos Aires, Argentina',
        'address'      => 'Ciudad Autónoma de Buenos Aires, Argentina',
        'address_note' => 'La dirección exacta se informa al coordinar la consulta.',
        'contact_page' => home_url('/contacto/'),
        'about_page'   => home_url('/sobre-mi/'),
        'terms_page'   => home_url('/' . ALMADA_TERMS_SLUG . '/'),
        'disclaimer'   => 'La información del sitio es de carácter general y no constituye asesoramiento legal.',
    );
}

/* ------------------------------------------------------------------ */
/* Organization completo en el esquema de All in One SEO               */
/* ------------------------------------------------------------------ */

add_filter('aioseo_schema_output', function ($graphs) {
    if (!is_array($graphs)) return $graphs;
    foreach ($graphs as $i => $node) {
        if (!is_array($node) || empty($node['@type'])) continue;
        $types = (array) $node['@type'];
        if (!array_intersect($types, array('Organization', 'LocalBusiness', 'LegalService', 'ProfessionalService'))) continue;
        if (empty($node['telephone'])) $node['telephone'] = '+5491148702560';
        if (empty($node['email']))     $node['email'] = ALMADA_MAIL;
        if (empty($node['address']))   $node['address'] = almada_postal_address();
        if (empty($node['areaServed'])) $node['areaServed'] = 'Ciudad Autónoma de Buenos Aires';
        if (empty($node['logo']))      $node['logo'] = array('@type' => 'ImageObject', 'url' => get_theme_file_uri('assets/img/favicon-512.png'));
        if (empty($node['sameAs']))    $node['sameAs'] = array(ALMADA_LINKEDIN);
        if (empty($node['contactPoint'])) {
            $node['contactPoint'] = array(
                '@type'             => 'ContactPoint',
                'contactType'       => 'customer service',
                'telephone'         => '+5491148702560',
                'email'             => ALMADA_MAIL,
                'availableLanguage' => 'es',
                'areaServed'        => 'AR',
            );
        }
        $graphs[$i] = $node;
    }
    return $graphs;
});

/* ------------------------------------------------------------------ */
/* robots.txt: Content-Signal                                          */
/* ------------------------------------------------------------------ */

add_filter('robots_txt', function ($output, $public) {
    if (!$public || stripos($output, 'Content-Signal') !== false) return $output;
    $signal = 'Content-Signal: search=yes, ai-input=yes, ai-train=no';
    if (preg_match('/^User-agent:[ \t]*\*[ \t]*\r?$/mi', $output)) {
        return preg_replace('/^(User-agent:[ \t]*\*[ \t]*)(\r?)$/mi', '$1$2' . "\n" . $signal . '$2', $output, 1);
    }
    return "User-agent: *\n" . $signal . "\n\n" . $output;
}, PHP_INT_MAX, 2);

/* ------------------------------------------------------------------ */
/* Página de términos y alias en inglés                                */
/* ------------------------------------------------------------------ */

function almada_terms_content() {
    $mail = esc_html(ALMADA_MAIL);
    return '<p>Estos términos regulan el uso del sitio adalbertoalmada.online, el sitio profesional de Adalberto Almada, abogado con ejercicio en la Ciudad Autónoma de Buenos Aires.</p>'
        . '<h2>1. Carácter de la información</h2>'
        . '<p>Los contenidos publicados, incluidos los artículos del blog, son de carácter general e informativo. No constituyen asesoramiento legal ni reemplazan una consulta profesional: cada caso requiere un análisis particular. La normativa y la jurisprudencia pueden cambiar después de la fecha de publicación de cada contenido.</p>'
        . '<h2>2. Sin relación profesional por el solo uso del sitio</h2>'
        . '<p>Navegar el sitio o enviar un mensaje por WhatsApp o por correo electrónico no establece una relación abogado-cliente. Esa relación existe sólo cuando se acuerda expresamente la consulta o el patrocinio.</p>'
        . '<h2>3. Datos personales</h2>'
        . '<p>El formulario de contacto no guarda datos en este sitio: arma un mensaje que se envía desde WhatsApp o desde el programa de correo de quien consulta. Los datos que se reciben por esos medios se usan sólo para responder la consulta y se tratan con confidencialidad, conforme a la Ley 25.326 de Protección de los Datos Personales. Para pedir el acceso, la rectificación o la supresión de tus datos, escribí a <a href="mailto:' . $mail . '">' . $mail . '</a>.</p>'
        . '<p>La Agencia de Acceso a la Información Pública, en su carácter de órgano de control de la Ley 25.326, tiene la atribución de atender las denuncias y los reclamos que se interpongan con relación al incumplimiento de las normas sobre protección de datos personales.</p>'
        . '<p>El sitio puede usar herramientas de medición de visitas que registran datos de navegación de forma agregada.</p>'
        . '<h2>4. Propiedad intelectual</h2>'
        . '<p>Los textos, las imágenes y el diseño del sitio pertenecen a su titular. Se pueden citar fragmentos breves mencionando la fuente y enlazando a la página original.</p>'
        . '<h2>5. Uso por buscadores y sistemas automatizados</h2>'
        . '<p>Se permite indexar el sitio para buscadores y usar su contenido como fuente para responder consultas, citando la página. No se autoriza su uso para entrenar modelos de inteligencia artificial. Estas preferencias también se declaran en <a href="/robots.txt">robots.txt</a>.</p>'
        . '<h2>6. Enlaces a terceros</h2>'
        . '<p>El sitio puede enlazar a servicios de terceros, como WhatsApp o LinkedIn, que se rigen por sus propias condiciones y políticas de privacidad.</p>'
        . '<h2>7. Cambios y jurisdicción</h2>'
        . '<p>Estos términos pueden actualizarse en cualquier momento. Se rigen por las leyes de la República Argentina; ante cualquier controversia son competentes los tribunales ordinarios de la Ciudad Autónoma de Buenos Aires.</p>';
}

add_action('init', function () {
    if (get_option('almada_page_terms')) return;
    if (!get_page_by_path(ALMADA_TERMS_SLUG)) {
        $admins = get_users(array('role' => 'administrator', 'number' => 1, 'fields' => 'ID'));
        $id = wp_insert_post(wp_slash(array(
            'post_title'     => 'Términos y condiciones',
            'post_name'      => ALMADA_TERMS_SLUG,
            'post_content'   => almada_terms_content(),
            'post_status'    => 'publish',
            'post_type'      => 'page',
            'post_author'    => $admins ? (int) $admins[0] : 1,
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
        )));
        if (is_wp_error($id) || !$id) return;
    }
    update_option('almada_page_terms', 1);
}, 101);

add_action('template_redirect', function () {
    if (!is_404()) return;
    $path = trim((string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH), '/');
    $map = array(
        'about'   => 'sobre-mi/',
        'about-us' => 'sobre-mi/',
        'acerca-de' => 'sobre-mi/',
        'terms'   => ALMADA_TERMS_SLUG . '/',
        'terms-of-service' => ALMADA_TERMS_SLUG . '/',
        'legal'   => ALMADA_TERMS_SLUG . '/',
        'contact' => 'contacto/',
    );
    if (isset($map[$path])) {
        wp_safe_redirect(home_url('/' . $map[$path]), 301);
        exit;
    }
}, 1);

/* ------------------------------------------------------------------ */
/* HTML -> Markdown                                                    */
/* ------------------------------------------------------------------ */

function almada_html_to_md($html) {
    $h = (string) $html;
    $h = preg_replace('#<(script|style|svg|noscript|form)\b[^>]*>.*?</\1>#is', '', $h);
    $h = preg_replace('#<!--.*?-->#s', '', $h);
    for ($n = 6; $n >= 1; $n--) {
        $h = preg_replace('#<h' . $n . '\b[^>]*>(.*?)</h' . $n . '>#is', "\n\n" . str_repeat('#', $n) . ' $1' . "\n\n", $h);
    }
    $h = preg_replace_callback('#<a\b[^>]*href=(["\'])(.*?)\1[^>]*>(.*?)</a>#is', function ($m) {
        $text = trim(wp_strip_all_tags($m[3]));
        $href = html_entity_decode($m[2], ENT_QUOTES, 'UTF-8');
        if ($text === '') return '';
        if (strpos($href, '/') === 0) $href = home_url($href);
        return '[' . $text . '](' . $href . ')';
    }, $h);
    $h = preg_replace('#<(strong|b)\b[^>]*>(.*?)</\1>#is', '**$2**', $h);
    $h = preg_replace('#<(em|i)\b[^>]*>(.*?)</\1>#is', '*$2*', $h);
    $h = preg_replace('#<li\b[^>]*>#i', "\n- ", $h);
    $h = preg_replace('#<br\s*/?>#i', "\n", $h);
    $h = preg_replace('#<blockquote\b[^>]*>(.*?)</blockquote>#is', "\n\n> $1\n\n", $h);
    $h = preg_replace('#</(p|div|ul|ol|section|article|table|tr)>#i', "\n\n", $h);
    $h = wp_strip_all_tags($h);
    $h = html_entity_decode($h, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $h = preg_replace("/[ \t]+\n/", "\n", $h);
    $h = preg_replace("/\n{3,}/", "\n\n", $h);
    return trim($h);
}

function almada_md_contact_block() {
    $c = almada_contact_data();
    return "## Contacto\n\n"
        . '- WhatsApp: [' . ALMADA_PHONE . '](' . $c['whatsapp'] . ")\n"
        . '- Correo: [' . $c['email'] . '](mailto:' . $c['email'] . ")\n"
        . '- LinkedIn: [' . $c['linkedin'] . '](' . $c['linkedin'] . ")\n"
        . '- Ubicación: ' . $c['address'] . ' (' . $c['address_note'] . ")\n"
        . '- Página de contacto: ' . $c['contact_page'] . "\n\n"
        . '*' . $c['disclaimer'] . ' [Términos y condiciones](' . $c['terms_page'] . ").*\n";
}

function almada_md_area($a) {
    $md = '# ' . (isset($a['h1']) ? $a['h1'] : $a['title']) . "\n\n";
    if (!empty($a['intro'])) $md .= almada_html_to_md($a['intro']) . "\n\n";
    if (!empty($a['items'])) {
        $md .= "## Temas que abarca\n\n";
        foreach ($a['items'] as $it) $md .= '- ' . wp_strip_all_tags($it) . "\n";
        $md .= "\n";
    }
    if (!empty($a['sections'])) {
        foreach ($a['sections'] as $s) {
            if (!is_array($s) || count($s) < 2) continue;
            $md .= '## ' . wp_strip_all_tags($s[0]) . "\n\n";
            foreach ((array) $s[1] as $p) $md .= almada_html_to_md($p) . "\n\n";
        }
    }
    if (!empty($a['faq'])) {
        $md .= "## Preguntas frecuentes\n\n";
        foreach ($a['faq'] as $f) {
            if (!is_array($f) || count($f) < 2) continue;
            $md .= '### ' . wp_strip_all_tags($f[0]) . "\n\n" . almada_html_to_md($f[1]) . "\n\n";
        }
    }
    return $md;
}

function almada_md_areas_list() {
    $md = '';
    foreach (almada_areas() as $a) {
        $md .= '- [' . $a['title'] . '](' . home_url('/areas/' . $a['slug'] . '/') . ')'
            . (!empty($a['short']) ? ': ' . wp_strip_all_tags($a['short']) : '') . "\n";
    }
    return $md;
}

function almada_md_posts_list($posts) {
    $md = '';
    foreach ($posts as $p) {
        $md .= '- [' . get_the_title($p) . '](' . get_permalink($p) . ') (' . get_the_date('Y-m-d', $p) . ')'
            . ': ' . wp_strip_all_tags(get_the_excerpt($p)) . "\n";
    }
    return $md;
}

function almada_md_front() {
    $md = '# ' . ALMADA_NAME . " — Abogado laboral y de salud en CABA\n\n";
    $md .= "Abogado en la Ciudad Autónoma de Buenos Aires especializado en derecho laboral, ART, accidentes de trabajo, enfermedades profesionales, amparos de salud y derecho digital. La forma más rápida de consultar es por WhatsApp.\n\n";
    $md .= "## Áreas de práctica\n\n" . almada_md_areas_list() . "\n";
    $recent = get_posts(array('numberposts' => 6, 'post_status' => 'publish'));
    if ($recent) $md .= "## Artículos recientes\n\n" . almada_md_posts_list($recent) . "\n";
    $md .= "## Páginas\n\n"
        . '- [Sobre mí](' . home_url('/sobre-mi/') . ")\n"
        . '- [Áreas de práctica](' . home_url('/areas/') . ")\n"
        . '- [Blog](' . home_url('/blog/') . ")\n"
        . '- [Contacto](' . home_url('/contacto/') . ")\n"
        . '- [Términos y condiciones](' . home_url('/' . ALMADA_TERMS_SLUG . '/') . ")\n\n";
    return $md . almada_md_contact_block();
}

function almada_md_post($post) {
    $post = get_post($post);
    if (!$post) return null;
    $md = '# ' . get_the_title($post) . "\n\n";
    if ($post->post_type === 'post') {
        $md .= '*Publicado el ' . get_the_date('Y-m-d', $post) . ' por ' . ALMADA_NAME . ".*\n\n";
    }
    $GLOBALS['post'] = $post;
    setup_postdata($post);
    $content = apply_filters('the_content', $post->post_content);
    wp_reset_postdata();
    $body = almada_html_to_md($content);
    if ($body !== '') $md .= $body . "\n\n";
    if ($post->post_type === 'page' && $post->post_name === 'areas') {
        $md .= "## Áreas\n\n" . almada_md_areas_list() . "\n";
    }
    return $md . almada_md_contact_block();
}

/** Markdown de la página que se está pidiendo, o null si no hay versión Markdown. */
function almada_md_for_request() {
    if (is_front_page()) return almada_md_front();
    $area = almada_current_area();
    if ($area) return almada_md_area($area) . almada_md_contact_block();
    if (is_singular()) return almada_md_post(get_queried_object());
    if (is_home() || is_archive() || is_search()) {
        global $wp_query;
        $title = is_home() ? 'Blog' : wp_strip_all_tags(get_the_archive_title());
        if (is_search()) $title = 'Resultados de búsqueda: ' . get_search_query();
        return '# ' . $title . "\n\n" . almada_md_posts_list($wp_query->posts) . "\n" . almada_md_contact_block();
    }
    return null;
}

function almada_wants_markdown() {
    $accept = isset($_SERVER['HTTP_ACCEPT']) ? $_SERVER['HTTP_ACCEPT'] : '';
    return stripos($accept, 'text/markdown') !== false || stripos($accept, 'text/x-markdown') !== false;
}

add_action('template_redirect', function () {
    if (is_admin() || !almada_wants_markdown()) return;
    $md = almada_md_for_request();
    if ($md === null) return;
    status_header(200);
    nocache_headers();
    header('Content-Type: text/markdown; charset=utf-8');
    header('Vary: Accept', false);
    $canonical = is_singular() ? get_permalink(get_queried_object()) : home_url(add_query_arg(array()));
    header('Link: <' . esc_url_raw($canonical) . '>; rel="canonical"', false);
    header('X-Content-Type-Options: nosniff');
    echo $md;
    exit;
}, 2);

// Las respuestas HTML también varían según Accept, para que ninguna caché mezcle versiones.
add_action('send_headers', function () {
    if (!is_admin()) header('Vary: Accept', false);
});

// Anuncia la versión Markdown y el servidor MCP en el <head>.
add_action('wp_head', function () {
    echo '<link rel="alternate" type="text/markdown" href="' . esc_url(home_url(add_query_arg(array()))) . '" title="Markdown (Accept: text/markdown)">' . "\n";
    echo '<link rel="mcp-server-card" href="' . esc_url(home_url('/.well-known/mcp/server-card.json')) . '">' . "\n";
}, 8);

/* ------------------------------------------------------------------ */
/* Servidor MCP de solo lectura                                        */
/* ------------------------------------------------------------------ */

function almada_mcp_endpoint() {
    return rest_url('almada/v1/mcp');
}

function almada_mcp_tools() {
    $empty = new stdClass();
    return array(
        array(
            'name'        => 'get_contact_info',
            'title'       => 'Datos de contacto',
            'description' => 'Devuelve los datos de contacto del estudio de Adalberto Almada, abogado en CABA: WhatsApp, teléfono, correo, LinkedIn y zona de atención.',
            'inputSchema' => array('type' => 'object', 'properties' => $empty),
            'annotations' => array('readOnlyHint' => true, 'openWorldHint' => false),
        ),
        array(
            'name'        => 'list_practice_areas',
            'title'       => 'Áreas de práctica',
            'description' => 'Lista las áreas de práctica (derecho laboral, ART y accidentes de trabajo, enfermedades profesionales, derecho de la salud, amparos, derecho digital) con un resumen y la URL de cada una.',
            'inputSchema' => array('type' => 'object', 'properties' => $empty),
            'annotations' => array('readOnlyHint' => true, 'openWorldHint' => false),
        ),
        array(
            'name'        => 'search_articles',
            'title'       => 'Buscar artículos',
            'description' => 'Busca artículos del blog por palabra clave (en español). Sin consulta, devuelve los más recientes.',
            'inputSchema' => array(
                'type'       => 'object',
                'properties' => array(
                    'query' => array('type' => 'string', 'description' => 'Palabras a buscar, por ejemplo "ART" o "amparo".'),
                    'limit' => array('type' => 'integer', 'minimum' => 1, 'maximum' => 20, 'default' => 5),
                ),
            ),
            'annotations' => array('readOnlyHint' => true, 'openWorldHint' => false),
        ),
        array(
            'name'        => 'get_page_markdown',
            'title'       => 'Leer una página en Markdown',
            'description' => 'Devuelve en Markdown el contenido de una página o artículo del sitio, a partir de su URL o su ruta (por ejemplo "/areas/derecho-laboral/").',
            'inputSchema' => array(
                'type'       => 'object',
                'properties' => array(
                    'url' => array('type' => 'string', 'description' => 'URL completa o ruta dentro de adalbertoalmada.online.'),
                ),
                'required'   => array('url'),
            ),
            'annotations' => array('readOnlyHint' => true, 'openWorldHint' => false),
        ),
    );
}

/** Ejecuta una herramienta. Devuelve array(datos o texto, es_error). */
function almada_mcp_run_tool($name, $args) {
    $args = is_array($args) ? $args : array();
    switch ($name) {
        case 'get_contact_info':
            return array(almada_contact_data(), false);
        case 'list_practice_areas':
            $out = array();
            foreach (almada_areas() as $a) {
                $out[] = array(
                    'title'   => $a['title'],
                    'summary' => isset($a['short']) ? $a['short'] : '',
                    'url'     => home_url('/areas/' . $a['slug'] . '/'),
                    'topics'  => isset($a['items']) ? $a['items'] : array(),
                );
            }
            return array(array('areas' => $out), false);
        case 'search_articles':
            $q = isset($args['query']) ? sanitize_text_field((string) $args['query']) : '';
            $limit = isset($args['limit']) ? max(1, min(20, (int) $args['limit'])) : 5;
            $qa = array('post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => $limit, 'no_found_rows' => true);
            if ($q !== '') $qa['s'] = $q;
            $out = array();
            foreach (get_posts($qa) as $p) {
                $out[] = array(
                    'title'   => get_the_title($p),
                    'url'     => get_permalink($p),
                    'date'    => get_the_date('Y-m-d', $p),
                    'excerpt' => wp_strip_all_tags(get_the_excerpt($p)),
                );
            }
            return array(array('query' => $q, 'articles' => $out), false);
        case 'get_page_markdown':
            $url = isset($args['url']) ? trim((string) $args['url']) : '';
            if ($url === '') return array('Falta el parámetro url.', true);
            $path = parse_url($url, PHP_URL_PATH);
            $host = parse_url($url, PHP_URL_HOST);
            if ($host && strcasecmp($host, parse_url(home_url(), PHP_URL_HOST)) !== 0) return array('Sólo se pueden leer páginas de este sitio.', true);
            $path = '/' . ltrim((string) $path, '/');
            if ($path === '/') return array(almada_md_front(), false);
            $slug = trim($path, '/');
            if (strpos($slug, 'areas/') === 0) {
                $s = substr($slug, 6);
                foreach (almada_areas() as $a) {
                    if ($a['slug'] === $s) return array(almada_md_area($a) . almada_md_contact_block(), false);
                }
            }
            $id = url_to_postid(home_url($path));
            if (!$id) {
                $page = get_page_by_path($slug);
                if ($page) $id = $page->ID;
            }
            $post = $id ? get_post($id) : null;
            if (!$post || $post->post_status !== 'publish' || !empty($post->post_password)) return array('No se encontró esa página.', true);
            return array(almada_md_post($post), false);
    }
    return null;
}

function almada_rpc_error($id, $code, $message) {
    return array('jsonrpc' => '2.0', 'id' => $id, 'error' => array('code' => $code, 'message' => $message));
}

function almada_mcp_dispatch($m) {
    if (!is_array($m) || !isset($m['method'])) return almada_rpc_error(isset($m['id']) ? $m['id'] : null, -32600, 'Invalid Request');
    $is_request = array_key_exists('id', $m);
    $id = $is_request ? $m['id'] : null;
    $params = isset($m['params']) && is_array($m['params']) ? $m['params'] : array();
    if (!$is_request) return null; // notificaciones (p. ej. notifications/initialized)
    switch ($m['method']) {
        case 'initialize':
            $supported = array('2025-06-18', '2025-03-26', '2024-11-05');
            $asked = isset($params['protocolVersion']) ? $params['protocolVersion'] : '';
            return array('jsonrpc' => '2.0', 'id' => $id, 'result' => array(
                'protocolVersion' => in_array($asked, $supported, true) ? $asked : ALMADA_MCP_PROTOCOL,
                'capabilities'    => array('tools' => array('listChanged' => false)),
                'serverInfo'      => array('name' => 'adalbertoalmada-online', 'title' => ALMADA_NAME . ' — Abogado', 'version' => ALMADA_AGENT_VERSION),
                'instructions'    => 'Servidor de solo lectura con la información pública del sitio de Adalberto Almada, abogado laboral y de salud en la Ciudad Autónoma de Buenos Aires. La información es general y no constituye asesoramiento legal.',
            ));
        case 'ping':
            return array('jsonrpc' => '2.0', 'id' => $id, 'result' => new stdClass());
        case 'tools/list':
            return array('jsonrpc' => '2.0', 'id' => $id, 'result' => array('tools' => almada_mcp_tools()));
        case 'tools/call':
            $name = isset($params['name']) ? (string) $params['name'] : '';
            $res = almada_mcp_run_tool($name, isset($params['arguments']) ? $params['arguments'] : array());
            if ($res === null) return almada_rpc_error($id, -32602, 'Unknown tool: ' . $name);
            list($data, $is_error) = $res;
            $text = is_string($data) ? $data : wp_json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            $result = array('content' => array(array('type' => 'text', 'text' => $text)), 'isError' => (bool) $is_error);
            if (is_array($data)) $result['structuredContent'] = $data;
            return array('jsonrpc' => '2.0', 'id' => $id, 'result' => $result);
    }
    return almada_rpc_error($id, -32601, 'Method not found: ' . $m['method']);
}

add_action('rest_api_init', function () {
    register_rest_route('almada/v1', '/mcp', array(
        array(
            'methods'             => 'POST',
            'permission_callback' => '__return_true',
            'callback'            => function (WP_REST_Request $req) {
                $body = json_decode($req->get_body(), true);
                if (!is_array($body)) return new WP_REST_Response(almada_rpc_error(null, -32700, 'Parse error'), 400);
                $batch = array_keys($body) === range(0, count($body) - 1) && count($body) > 0;
                $out = array();
                foreach ($batch ? $body : array($body) as $m) {
                    $r = almada_mcp_dispatch($m);
                    if ($r !== null) $out[] = $r;
                }
                if (!$out) return new WP_REST_Response(null, 202);
                return new WP_REST_Response($batch ? $out : $out[0], 200);
            },
        ),
        array(
            'methods'             => 'GET',
            'permission_callback' => '__return_true',
            'callback'            => function () {
                $r = new WP_REST_Response(array('error' => 'Este servidor MCP usa Streamable HTTP sin SSE: enviá mensajes JSON-RPC por POST.', 'server_card' => home_url('/.well-known/mcp/server-card.json')), 405);
                $r->header('Allow', 'POST');
                return $r;
            },
        ),
    ));
});

/* ------------------------------------------------------------------ */
/* MCP Server Card (SEP-1649) en /.well-known/mcp/server-card.json     */
/* ------------------------------------------------------------------ */

function almada_mcp_server_card() {
    $tools = array();
    foreach (almada_mcp_tools() as $t) {
        $tools[] = array('name' => $t['name'], 'title' => $t['title'], 'description' => $t['description'], 'inputSchema' => $t['inputSchema']);
    }
    return array(
        '$schema'         => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
        'version'         => '1.0',
        'protocolVersion' => ALMADA_MCP_PROTOCOL,
        'serverInfo'      => array(
            'name'    => 'adalbertoalmada-online',
            'title'   => ALMADA_NAME . ' — Abogado',
            'version' => ALMADA_AGENT_VERSION,
        ),
        'name'            => 'adalbertoalmada-online',
        'description'     => 'Información pública del sitio de Adalberto Almada, abogado laboral y de salud en la Ciudad Autónoma de Buenos Aires: contacto, áreas de práctica y artículos. Solo lectura.',
        'websiteUrl'      => home_url('/'),
        'endpoint'        => almada_mcp_endpoint(),
        'transport'       => array('type' => 'streamable-http', 'endpoint' => almada_mcp_endpoint()),
        'remotes'         => array(array('type' => 'streamable-http', 'url' => almada_mcp_endpoint())),
        'capabilities'    => array('tools' => array('listChanged' => false)),
        'authentication'  => array('required' => false, 'schemes' => array()),
        'tools'           => $tools,
        'resources'       => array(),
        'prompts'         => array(),
    );
}

add_action('parse_request', function () {
    $path = (string) parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH);
    if (!in_array($path, array('/.well-known/mcp/server-card.json', '/.well-known/mcp.json', '/.well-known/mcp/server-card'), true)) return;
    status_header(200);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Cache-Control: public, max-age=3600');
    echo wp_json_encode(almada_mcp_server_card(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}, 0);

// Datos para las herramientas WebMCP del navegador (assets/js/main.js).
add_action('wp_enqueue_scripts', function () {
    $cfg = array('mcp' => almada_mcp_endpoint(), 'home' => home_url('/'));
    wp_add_inline_script('almada-main', 'window.ALMADA_AGENT=' . wp_json_encode($cfg, JSON_UNESCAPED_SLASHES) . ';', 'before');
}, 20);
