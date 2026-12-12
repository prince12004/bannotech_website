<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Escape a value for HTML output. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** A website setting managed from Admin > Website Settings. */
function setting($key, $default = '')
{
    static $all = NULL;
    if ($all === NULL) {
        $all = get_instance()->Data_model->settings();
    }
    return isset($all[$key]) ? $all[$key] : $default;
}

/** Public URL of a stored image path (handles spaces in file names). */
function media($path)
{
    $path = trim((string) $path);
    if ($path === '') {
        $path = 'assets/images/resources/logo.png';
    }
    if (preg_match('#^https?://#i', $path)) {
        return e($path);
    }
    return e(base_url(implode('/', array_map('rawurlencode', explode('/', ltrim($path, '/'))))));
}

/** Only http(s), mailto, tel and relative links are allowed. */
function safe_url($url, $fallback = '#')
{
    $url = trim((string) $url);
    if ($url === '') {
        return $fallback;
    }
    if (preg_match('#^\s*([a-z][a-z0-9+.\-]*):#i', $url, $m) && ! in_array(strtolower($m[1]), array('http', 'https', 'mailto', 'tel'), TRUE)) {
        return $fallback;
    }
    return e($url);
}

/** WhatsApp chat link from the settings, or '' when no number is set. A bare 10-digit number is treated as Indian. */
function whatsapp_url()
{
    $number = preg_replace('/\D+/', '', setting('whatsapp_number') ?: setting('phone'));
    if ($number === '') {
        return '';
    }
    if (strlen($number) === 10) {
        $number = '91'.$number;
    }
    return 'https://wa.me/'.$number.'?text='.rawurlencode('Hello '.setting('site_name').', I would like to know more about your services.');
}

/** Initials for a circular avatar: "Rahul Sharma" -> "RS", "Amit" -> "A". */
function initials($name)
{
    $words = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
    if ( ! $words) {
        return '?';
    }
    $first = mb_strtoupper(mb_substr($words[0], 0, 1, 'UTF-8'), 'UTF-8');
    $last = count($words) > 1 ? mb_strtoupper(mb_substr(end($words), 0, 1, 'UTF-8'), 'UTF-8') : '';
    return $first.$last;
}

/** Avatar colour from a palette that suits the site theme; neighbouring cards get different colours. */
function avatar_color($index)
{
    $palette = array('#0087c1', '#5b4fcf', '#0f9d8a', '#d9730d', '#0b5ea8', '#c2417c');
    return $palette[((int) $index) % count($palette)];
}

function tel_href($phone)
{
    return 'tel:'.preg_replace('/[^0-9+]/', '', (string) $phone);
}

/** Split a textarea (one item per line) or a comma list into clean items. */
function split_list($text, $pattern = '/\r\n|\r|\n/')
{
    return array_values(array_filter(array_map('trim', preg_split($pattern, (string) $text)), 'strlen'));
}

function slugify($text)
{
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower((string) $text)), '-');
    return $slug === '' ? 'item' : substr($slug, 0, 140);
}

function service_url($service)
{
    $classic = array('web_development', 'app_devlopment', 'software_development', 'ui_ux_design', 'software_testing', 'api_integration');
    $slug = is_object($service) ? $service->slug : $service;
    return base_url(in_array($slug, $classic, TRUE) ? $slug : 'service/'.$slug);
}

function nice_date($date, $format = 'F d, Y')
{
    $ts = strtotime((string) $date);
    return $ts ? date($format, $ts) : '';
}

/** Plain-text summary of rich content. */
function summary($html, $length = 135)
{
    $text = html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES, 'UTF-8');
    $text = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
    if (mb_strlen($text) > $length) {
        $text = rtrim(mb_substr($text, 0, $length)).'…';
    }
    return e($text);
}

function reading_time($html)
{
    return max(1, (int) ceil(str_word_count(strip_tags((string) $html)) / 200));
}

function csrf_field()
{
    $CI = get_instance();
    return '<input type="hidden" name="'.$CI->security->get_csrf_token_name().'" value="'.$CI->security->get_csrf_hash().'">';
}

/** Whitelist sanitiser for rich-editor HTML. */
function clean_html($html)
{
    $html = trim((string) $html);
    if ($html === '') {
        return '';
    }
    $allowed = array(
        'p' => array(), 'br' => array(), 'hr' => array(), 'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array(), 'u' => array(), 's' => array(),
        'h2' => array(), 'h3' => array(), 'h4' => array(), 'h5' => array(), 'h6' => array(), 'ul' => array(), 'ol' => array('start'), 'li' => array(),
        'blockquote' => array(), 'code' => array(), 'pre' => array(), 'span' => array(), 'div' => array(), 'sub' => array(), 'sup' => array(),
        'a' => array('href', 'title', 'target'), 'img' => array('src', 'alt', 'width', 'height'),
        'figure' => array('class'), 'figcaption' => array(), 'oembed' => array('url'),
        'table' => array(), 'thead' => array(), 'tbody' => array(), 'tr' => array(), 'th' => array('colspan', 'rowspan'), 'td' => array('colspan', 'rowspan'),
    );
    $doc = new DOMDocument();
    $previous = libxml_use_internal_errors(TRUE);
    $doc->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>', LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    $body = $doc->getElementsByTagName('body')->item(0);
    if ( ! $body) {
        return '';
    }
    _clean_node($body, $allowed);
    $out = '';
    foreach ($body->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }
    return trim($out);
}

function _clean_node(DOMNode $node, array $allowed)
{
    foreach (iterator_to_array($node->childNodes) as $child) {
        if ($child instanceof DOMText) {
            continue;
        }
        if ( ! $child instanceof DOMElement) {
            $node->removeChild($child);
            continue;
        }
        $tag = strtolower($child->nodeName);
        if (in_array($tag, array('script', 'style', 'iframe', 'object', 'embed', 'form', 'svg', 'math', 'template', 'noscript'), TRUE)) {
            $node->removeChild($child);
            continue;
        }
        _clean_node($child, $allowed);
        if ( ! isset($allowed[$tag])) {
            while ($child->firstChild) {
                $node->insertBefore($child->firstChild, $child);
            }
            $node->removeChild($child);
            continue;
        }
        foreach (iterator_to_array($child->attributes) as $attr) {
            $name = strtolower($attr->nodeName);
            if ( ! in_array($name, $allowed[$tag], TRUE)) {
                $child->removeAttribute($attr->nodeName);
                continue;
            }
            if (in_array($name, array('href', 'src', 'url'), TRUE)) {
                $value = preg_replace('/[\x00-\x20]+/', '', $attr->nodeValue);
                if (preg_match('#^([a-z][a-z0-9+.\-]*):#i', $value, $m) && ! in_array(strtolower($m[1]), array('http', 'https', 'mailto', 'tel'), TRUE)) {
                    $child->removeAttribute($attr->nodeName);
                }
            }
        }
        if ($tag === 'a' && $child->getAttribute('target') !== '') {
            $child->setAttribute('rel', 'noopener noreferrer');
        }
    }
}

/** Hidden fields shared by every enquiry form (CSRF token, form name, spam trap). */
function lead_hidden($source)
{
    return csrf_field()
        .'<input type="hidden" name="source" value="'.e($source).'">'
        .'<input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="hp-field">';
}

/* ---------------- admin roles ---------------- */

/** Sections a sub-admin can be given: key => array(label, description). */
function admin_permissions()
{
    return array(
        'inquiries'    => array('Inquiries', 'View and update contact inquiries, export CSV'),
        'blog'         => array('Blog', 'Posts, categories and comments'),
        'projects'     => array('Projects', 'Projects and project categories'),
        'team'         => array('Team', 'Team members'),
        'faq_services' => array('FAQ and Services', 'FAQs and service pages'),
        'content'      => array('Content', 'Pages, SEO, testimonials and home page content'),
        'subscribers'  => array('Subscribers', 'Newsletter list'),
        'settings'     => array('Settings', 'General website settings'),
    );
}

function is_super_admin($admin)
{
    return $admin && $admin->role === 'Super Admin';
}

function admin_can($admin, $permission)
{
    if (is_super_admin($admin) || $permission === '') {
        return TRUE;
    }
    return $admin && in_array($permission, explode(',', (string) $admin->permissions), TRUE);
}

/**
 * Permission needed for an admin screen, given the method and its first argument.
 * '' means any signed-in admin. Anything not listed is Super Admin only.
 */
function admin_permission_for($method, $argument = '')
{
    $method = strtolower($method);
    $argument = (string) $argument;
    if (in_array($method, array('index', 'dashboard', 'edit_profile', 'updateprofile', 'changepassword'), TRUE)) {
        return '';
    }
    if (strpos($method, 'inquir') === 0) {
        return 'inquiries';
    }
    if (strpos($method, 'comment') === 0) {
        return 'blog';
    }
    if (strpos($method, 'subscriber') === 0) {
        return 'subscribers';
    }
    if ($method === 'policy') {
        return 'content';
    }
    if ($method === 'settings') {
        if ($argument === '' || $argument === 'general') {
            return 'settings';
        }
        return in_array($argument, array('home', 'about', 'why', 'sections'), TRUE) ? 'content' : 'super';
    }
    if (in_array($method, array('manage', 'create', 'edit', 'save', 'toggle', 'delete'), TRUE)) {
        $resources = array(
            'blog' => 'blog', 'blog_categories' => 'blog', 'projects' => 'projects', 'project_categories' => 'projects',
            'team' => 'team', 'faq' => 'faq_services', 'services' => 'faq_services', 'pages' => 'content', 'seo' => 'content',
            'testimonials' => 'content', 'counters' => 'content', 'process' => 'content', 'marquee' => 'content', 'tech' => 'content',
        );
        return isset($resources[$argument]) ? $resources[$argument] : 'super';
    }
    return 'super';
}

/** Permission needed to open an admin address such as "manage/blog". */
function admin_url_allowed($admin, $path)
{
    $parts = explode('/', $path);
    return admin_can($admin, admin_permission_for($parts[0], isset($parts[1]) ? $parts[1] : ''));
}
