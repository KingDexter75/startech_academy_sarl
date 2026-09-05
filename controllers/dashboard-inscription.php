<?php

/* ========== DASHBOARD INSCRIPTION (GESTION UTILISATEURS) ========== */

require_auth();

/* ========== Vérifier que l'utilisateur connecté est l'admin par défaut ========== */
$isDefaultAdmin = User::isLoggedIn() && User::isAdmin() && ($user = User::current()) && $user['email'] === 'admin@startech-academy.com';

/* ========== STATISTIQUES RAPIDES ===== */
$stats = [
    'hero'      => \Hero::count(),
    'portfolio' => \Portfolio::count(),
    'blog'      => \Blog::count(),
    'equipe'    => \Equipe::count(),
    'comments'  => \Commentaire::count(),
];

/* --- LISTE DES UTILISATEURS --- */
$users = \User::all('created_at DESC');

/* --- AJOUT D'UN UTILISATEUR (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } elseif (!$isDefaultAdmin) {
        flash_set('error', 'Seule l\'admin par défaut peut créer des utilisateurs.');
    } else {
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $role     = in_array($_POST['role'] ?? '', ['admin', 'editor'], true) ? $_POST['role'] : 'editor';

        if (empty($email) || !is_email($email)) {
            flash_set('error', 'Adresse email invalide.');
        } elseif (mb_strlen($password) < 8) {
            flash_set('error', 'Le mot de passe doit contenir au moins 8 caractères.');
        } elseif (\User::emailExists($email)) {
            flash_set('error', 'Cet email est déjà utilisé.');
        } else {
            \User::create(['email' => $email, 'password' => $password, 'role' => $role]);
            flash_set('success', 'Utilisateur créé avec succès.');
        }
    }
    redirect(PATH . '?page=dashboard-inscription');
}

/* --- SUPPRESSION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } elseif (!$isDefaultAdmin) {
        flash_set('error', 'Seule peut l\'admin par défaut peut supprimer des utilisateurs.');
    } else {
        $id = $_POST['id'] ?? '';
        if (\Entity::isUuid((string) $id) && \User::delete((string) $id)) {
            flash_set('success', 'Utilisateur supprimé avec succès.');
        } else {
            flash_set('error', 'Utilisateur introuvable.');
        }
    }
    redirect(PATH . '?page=dashboard-inscription');
}

/* --- BANNIR UN UTILISATEUR --- */
if (isset($_GET['ban_user'], $_GET['csrf']) && \Entity::isUuid($_GET['ban_user'])) {
    if (!csrf_verify($_GET['csrf'])) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } elseif (!$isDefaultAdmin) {
        flash_set('error', 'Seule peut l\'admin par défaut peut bannir des utilisateurs.');
    } else {
        \User::ban($_GET['ban_user']);
        flash_set('success', 'Utilisateur banni avec succès.');
    }
    redirect(PATH . '?page=dashboard-inscription');
}

/* --- MODIFIER MOT DE PASSE --- */
if (isset($_GET['action']) && $_GET['action'] === 'modify_password') {
    if (!csrf_verify($_GET['csrf'] ?? '')) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } elseif (!$isDefaultAdmin) {
        flash_set('error', 'Seule peut l\'admin par défaut peut modifier les mot de passe.');
    } else {
        $id = $_GET['id'] ?? '';
        if ($id === 'default' || $id === 'admin' || !\Entity::isUuid($id)) {
            flash_set('error', 'Impossible de modifier le mot de passe de cet utilisateur.');
        } else {
            flash_set('info', 'Page de modification de mot de passe en cours de développement.');
        }
    }
    redirect(PATH . '?page=dashboard-inscription');
}

/* --- LISTE --- */
//
// Le contenu de la vue sera inclus par index.php
// Les variables suivantes seront disponibles dans la vue :
// - $isDefaultAdmin: bool si l'admin connecté est l'admin par défaut
// - $stats: tableau des statistiques
// - $users: tableau des utilisateurs
//