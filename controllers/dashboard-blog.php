<?php

require_auth();

/* ========== BLOG - LISTE + SUPPRESSION ========== */
$pageUrl = PATH . '?page=dashboard-blog';

/* --- SUPPRESSION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_POST['id'] ?? '';
        $item = \Entity::isUuid((string) $id) ? \Blog::find((string) $id) : null;
        if ($item) {
            \Uploader::remove($item['cover']);
            \Blog::delete((string) $id);
            flash_set('success', 'Article supprimé avec succès.');
        } else {
            flash_set('error', 'Article introuvable.');
        }
    }
    redirect($pageUrl);
}

/* --- LISTE --- */
$blogs = \Blog::all('published_at DESC, created_at DESC');