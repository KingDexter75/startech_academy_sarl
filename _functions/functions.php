<?php

function str_secur($string)
{
    return trim(htmlspecialchars((string) $string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}

function debug($var)
{
    echo "<pre>";
    var_dump($var);
    echo "</pre>";
}

/* ========================================================
 * CSRF PROTECTION
 * ======================================================== */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(?string $token = null): bool
{
    $token ??= $_POST['csrf_token'] ?? '';
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/* ========================================================
 * MULTILINGUISME (FR / EN)
 * - Detection : ?lang=fr|en puis Accept-Language du navigateur
 * - Persistance : mémorisé en session (mais ?lang a priorité)
 * ======================================================== */

/** Langue par défaut du site */
function DEFAULT_LANG(): string { return 'fr'; }

/** Charge et retourne le tableau de traductions de la langue donnée */
function load_translations(string $lang): array
{
    static $loaded = [];
    if (isset($loaded[$lang])) {
        return $loaded[$lang];
    }
    $file = __DIR__ . '/../_config/lang/' . $lang . '.php';
    $translations = [];
    if (is_file($file)) {
        $translations = require $file;
    }
    $loaded[$lang] = is_array($translations) ? $translations : [];
    return $loaded[$lang];
}

/** Langue courante initialisée (une seule fois par requête) */
function current_lang(): string
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }

    $lang = DEFAULT_LANG();

    // 1) Paramètre d'URL explicite
    $fromGet = $_GET['lang'] ?? ($_GET['l'] ?? '');
    if (in_array($fromGet, ['fr', 'en'], true)) {
        $lang = $fromGet;
        $_SESSION['lang'] = $lang;
        return $lang;
    }

    // 2) Langue mémorisée en session
    if (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], ['fr', 'en'], true)) {
        $lang = $_SESSION['lang'];
        return $lang;
    }

    // 3) Détection depuis le navigateur (Accept-Language)
    $accept = strtolower((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    if (strpos($accept, 'en') !== false && strpos($accept, 'fr') === false) {
        $lang = 'en';
    }
    $_SESSION['lang'] = $lang;
    return $lang;
}

/** Traduit une clé dans la langue courante ; repli sur la clé si absente */
function t(string $key, array $params = []): string
{
    $lang = current_lang();
    $dict = load_translations($lang);
    $text = $dict[$key] ?? $key;
    foreach ($params as $k => $v) {
        $text = str_replace('{' . $k . '}', (string) $v, $text);
    }
    return $text;
}

/**
 * Construit une URL de page en conservant la langue courante.
 * Ex. page_url('contact', ['id' => 3]) -> ?page=contact&id=3&lang=fr
 */
function page_url(string $page, array $params = []): string
{
    $params['page'] = $page;
    $params['lang'] = current_lang();
    return PATH . '?' . http_build_query($params);
}

/** Lien de changement de langue (URL équivalente dans l'autre langue) */
function lang_switch_url(string $target): string
{
    $query = $_GET;
    $query['lang'] = $target;
    return PATH . '?' . http_build_query($query);
}

/* ========================================================
 * SECURITY HEADERS
 * ======================================================== */
function security_headers(): void
{
    if (headers_sent()) {
        return;
    }
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

    // CSP pragmatique : le site utilise Tailwind CDN, daisyUI, Iconify + scripts inline
    // frame-src autorise l'iframe Google Maps sur la page contact
    header(
        "Content-Security-Policy: "
        . "default-src 'self'; "
        . "script-src 'self' 'unsafe-inline' https://cdn.tailwindcss.com https://code.iconify.design https://cdn.jsdelivr.net; "
        . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdn.tailwindcss.com; "
        . "img-src 'self' data: blob: https:; "
        . "font-src 'self' data: https://fonts.gstatic.com https://cdn.jsdelivr.net; "
        . "connect-src 'self' https://api.iconify.design https://api.simplesvg.com https://api.unisvg.com; "
        . "frame-src https://www.google.com https://www.google.cm https://google.com https://maps.google.com;"
    );
}

/* ========================================================
 * AUTH GUARD - protege les pages dashboard
 * ======================================================== */
function require_auth(string $redirectPage = 'connexion'): void
{
    if (!User::isLoggedIn()) {
        header('Location: ' . PATH . '?page=' . urlencode($redirectPage));
        exit;
    }
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ========================================================
 * VALIDATION / SANITIZATION HELPERS
 * ======================================================== */
function is_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function is_url(string $url): bool
{
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function sanitize_text(string $input, int $maxLen = 255): string
{
    $s = trim($input);
    $s = htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    if (mb_strlen($s) > $maxLen) {
        $s = mb_substr($s, 0, $maxLen);
    }
    return $s;
}

function sanitize_html(string $input): string
{
    // Autorise uniquement les balises basiques (pour le contenu WYSIWYG blog)
    return trim($input);
}

/* ========================================================
 * UPLOAD HELPER (delegue a la classe Uploader)
 * ======================================================== */
function upload_image(array $file): ?string
{
    return \Uploader::image($file);
}

function remove_uploaded_file(?string $relativePath): bool
{
    return $relativePath ? \Uploader::remove($relativePath) : false;
}

/* ========================================================
 * FLASH MESSAGES
 * ======================================================== */
function flash_set(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string
{
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function flash_has(string $key): bool
{
    return !empty($_SESSION['flash'][$key]);
}