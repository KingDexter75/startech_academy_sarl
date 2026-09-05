<?php
/* ============================================================
 * Configuration StarTech Academy
 * ==========================================================*/

// Éviter la redéfinition des constantes si le fichier est inclus plusieurs fois
if (!defined('APP_ENV')) {
    define('APP_ENV', 'dev');
}

if (!defined('SELF_SCRIPT')) {
    define('SELF_SCRIPT', basename($_SERVER['SCRIPT_FILENAME']));
}

// Affichage des erreurs (DEV uniquement)
if (APP_ENV === 'dev') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ERROR | E_PARSE);
    ini_set('display_errors', '0');
}

// ============================================================
// ENCODAGE UTF-8 GLOBAL
// Garantit que les accents et caracteres speciaux sont traites
// correctement partout, independamment du php.ini.
// ============================================================
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}
if (function_exists('mb_http_output')) {
    mb_http_output('UTF-8');
}
ini_set('default_charset', 'UTF-8');

// ============================================================
// SESSIONS DURCIES AVEC SURVEILLANCE D'INACTIVITÉ
// ============================================================
// Ne lancer session_start() que si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Durée de vie de la session : 20 minutes d'inactivité
$sessionLifetime = 1200; // 20 min en secondes

// Définir les paramètres du cookie de session UNIQUEMENT si la session n'est pas encore démarrée
// ou si les params n'ont pas encore été définis
if (session_status() === PHP_SESSION_ACTIVE) {
    // Session déjà active, on met à jour les paramètres seulement si nécessaire
    // Mais on ne peut pas changer lifetime après le démarrage sans recréer la session
} else {
    $secure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => $sessionLifetime,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

// Suivi de l'activité : auto-déconnexion après timeout
if (isset($_SESSION['last_activity'])) {
    $inactive = time() - $_SESSION['last_activity'];
    if ($inactive > $sessionLifetime) {
        // Auto-déconnexion après timeout
        // Ne pas appeler User::logout() ici pour éviter les en-têtes déjà envoyés
        // On peut simplement invalider la session
        session_destroy();
        flash_set('error', 'Votre session a expiré par inactivité.');
        // Redirection sera gérée par le contrôleur
    }
}
$_SESSION['last_activity'] = time();

// Regeneration d'ID periodique (anti-fixation)
if (session_status() === PHP_SESSION_ACTIVE && !isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (session_status() === PHP_SESSION_ACTIVE
    && time() - $_SESSION['last_regeneration'] > 300) { // 5 min
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// ============================================================
// CHEMINS & CONSTANTES
// ============================================================
// Chemin absolu vers le répertoire racine de l'application
// Utilise $_SERVER['SCRIPT_FILENAME'] pour être indépendant du serveur
if (!defined('PATH_REQUIRE')) {
    define('PATH_REQUIRE', substr($_SERVER['SCRIPT_FILENAME'], 0, -9));
}
if (!defined('PATH')) {
    define('PATH',       substr($_SERVER['PHP_SELF'], 0, -9));
}

// UUID par requete (utilise par l'ancien code, garde pour compat)
// Generer l'UUID seulement au besoin, pas au chargement du config
// On stocke juste un indicateur que l'UUID a été generé
if (!defined('UUID_GENERATED')) {
    define('UUID_GENERATED', false);
}

// ============================================================
// BASE DE DONNEES
// ============================================================
// Utiliser des define() conditionnels pour éviter les conflits
if (!defined('DATABASE_HOST')) {
    define('DATABASE_HOST',     'localhost');
}
if (!defined('DATABASE_NAME')) {
    define('DATABASE_NAME',     'startech');
}
if (!defined('DATABASE_USER')) {
    define('DATABASE_USER',     'root');
}
if (!defined('DATABASE_PASSWORD')) {
    define('DATABASE_PASSWORD', '');
}