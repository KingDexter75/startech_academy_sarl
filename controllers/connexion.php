<?php

/* ========== CONNEXION / DECONNEXION ========== */

// Deja connecte -> redirect dashboard
if (User::isLoggedIn()) {
    redirect(PATH . "?page=dashboard");
}

/* Traitement login */
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    if (!csrf_verify()) {
        $errors['csrf'] = "Jeton CSRF invalide.";
    } else {
        $email    = trim(strtolower($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        if (User::login($email, $password)) {
            flash_set('success', 'Connexion reussie. Bienvenue !');
            redirect(PATH . "?page=dashboard");
        } else {
            $errors['auth'] = "Email ou mot de passe incorrect.";
            flash_set('error', 'Email ou mot de passe incorrect.');
        }
    }
}