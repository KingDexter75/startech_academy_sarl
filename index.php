<?php

include_once "_functions/functions.php";
include_once "_config/config.php";
include_once "_classes/Autoloader.php";

Autoloader::register();
include_once "_config/db.php";

// En-tetes de securite
security_headers();

// Creation de l'administrateur par defaut au premier demarrage
// (ignore silencieusement si la table n'existe pas encore)
try {
    User::seedDefaultAdmin();
} catch (Throwable) {
    // Table 'users' pas encore creee : on ignore
}

// Definition de la page courante
if (isset($_GET['page']) and !empty($_GET['page'])) {
    $page = trim(strtolower($_GET['page']));
} else {
    $page = "home";
}

// Tableau des pages
$allPages = scandir("controllers/");

if (in_array($page . ".php", $allPages)) {
    include_once "controllers/" . $page . ".php";
    include_once "views/" . $page . ".php";
} else {
    http_response_code(404);
    include_once "views/404.php";
    exit;
}