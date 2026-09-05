<?php

require_auth();

/* Dashboard principal : stats rapides */
$stats = [
    'hero'      => \Hero::count(),
    'portfolio' => \Portfolio::count(),
    'blog'      => \Blog::count(),
    'equipe'    => \Equipe::count(),
    'comments'  => \Commentaire::count(),
];

/* Logout */
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    if (csrf_verify($_GET['csrf'] ?? '')) {
        User::logout();
        flash_set('success', 'Deconnexion reussie.');
        redirect(PATH . "?page=connexion");
    }
}

/* --- GESTION DES UTILISATEURS --- */

/* Suppression d'utilisateur */
if (isset($_GET['action']) && $_GET['action'] === 'delete_user') {
    if (!csrf_verify($_GET['csrf'] ?? '')) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_GET['id'] ?? '';
        // Interdiction de supprimer l'admin par défaut
        if ($id === 'default' || $id === 'admin' || !User::isUuid($id)) {
            flash_set('error', 'Impossible de supprimer cet utilisateur.');
        } elseif (\Equipe::delete($id)) { // Utilise Equipe::delete comme exemple, à adapter
            flash_set('success', 'Utilisateur supprimé avec succès.');
        } else {
            flash_set('error', 'Utilisateur introuvable.');
        }
    }
    redirect(PATH . "?page=inscription");
}

/* Bannir un utilisateur */
if (isset($_GET['action']) && $_GET['action'] === 'ban_user') {
    if (!csrf_verify($_GET['csrf'] ?? '')) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_GET['id'] ?? '';
        // Interdiction de bannir l'admin par défaut
        if ($id === 'default' || $id === 'admin' || !User::isUuid($id)) {
            flash_set('error', 'Impossible de bannir cet utilisateur.');
        } elseif (\User::ban($id)) { // Fonction ban à créer
            flash_set('success', 'Utilisateur banni avec succès.');
        } else {
            flash_set('error', 'Utilisateur introuvable.');
        }
    }
    redirect(PATH . "?page=inscription");
}

/* Modifier le mot de passe d'un utilisateur */
if (isset($_GET['action']) && $_GET['action'] === 'modify_password') {
    if (!csrf_verify($_GET['csrf'] ?? '')) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_GET['id'] ?? '';
        // Interdiction de modifier le mot de passe de l'admin par défaut
        if ($id === 'default' || $id === 'admin' || !User::isUuid($id)) {
            flash_set('error', 'Impossible de modifier le mot de passe de cet utilisateur.');
        } else {
            // Rediriger vers une page de modification de mot de passe
            // ou simplement afficher un message
            flash_set('info', 'Page de modification de mot de passe en cours de développement.');
        }
    }
    redirect(PATH . "?page=inscription");
}