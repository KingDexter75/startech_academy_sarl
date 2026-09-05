<?php

require_auth();

/* ========== COMMENTAIRES - MODERATION ========== */
$pageUrl = PATH . '?page=dashboard-commentaires';

/* --- SUPPRESSION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_POST['id'] ?? '';
        if (\Entity::isUuid((string) $id) && \Commentaire::delete((string) $id)) {
            flash_set('success', 'Commentaire supprimé avec succès.');
        } else {
            flash_set('error', 'Commentaire introuvable.');
        }
    }
    redirect($pageUrl);
}

/* --- APPROUVE / DESAPPROUVE --- */
if (isset($_GET['approve'], $_GET['csrf']) && \Entity::isUuid($_GET['approve'])) {
    if (csrf_verify($_GET['csrf'])) {
        \Commentaire::update($_GET['approve'], ['approved' => 1])
            ? flash_set('success', 'Commentaire approuvé : il est maintenant visible sur le site.')
            : flash_set('error', 'Échec de l\'approbation.');
    } else {
        flash_set('error', 'Jeton de sécurité invalide.');
    }
    redirect($pageUrl);
}

if (isset($_GET['unapprove'], $_GET['csrf']) && \Entity::isUuid($_GET['unapprove'])) {
    if (csrf_verify($_GET['csrf'])) {
        \Commentaire::update($_GET['unapprove'], ['approved' => 0])
            ? flash_set('info', 'Commentaire masqué du site public.')
            : flash_set('error', 'Échec du masquage.');
    } else {
        flash_set('error', 'Jeton de sécurité invalide.');
    }
    redirect($pageUrl);
}

/* --- AJOUT / MODIFICATION MANUELLE (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
        redirect($pageUrl);
    }

    $isEdit = !empty($_POST['id']) && \Entity::isUuid((string) $_POST['id']);

    $data = [
        'author'       => trim($_POST['author'] ?? ''),
        'email'        => trim($_POST['email'] ?? ''),
        'message'      => trim($_POST['message'] ?? ''),
        'comment_date' => $_POST['comment_date'] ?? date('Y-m-d'),
        'approved'     => isset($_POST['approved']) ? 1 : 0,
    ];

    if ($isEdit) {
        \Commentaire::update($_POST['id'], $data)
            ? flash_set('success', 'Commentaire mis à jour avec succès.')
            : flash_set('error', 'Échec de la mise à jour : auteur et message obligatoires.');
    } else {
        \Commentaire::create($data)
            ? flash_set('success', 'Commentaire publié avec succès.')
            : flash_set('error', 'Échec de l\'ajout : auteur et message obligatoires.');
    }
    redirect($pageUrl);
}

/* --- EDITION (GET ?edit=) --- */
$editItem = null;
if (isset($_GET['edit']) && \Entity::isUuid($_GET['edit'])) {
    $editItem = \Commentaire::find($_GET['edit']);
}

/* --- LISTE --- */
$commentaires = \Commentaire::all('created_at DESC');