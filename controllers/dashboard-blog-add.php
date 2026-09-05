<?php

require_auth();

/* ========== BLOG - REDACTION / MODIFICATION ========== */
$pageUrl = PATH . '?page=dashboard-blog-add';

/* Nettoie le contenu WYSIWYG : garde uniquement les balises autorisees */
function blog_sanitize_content(string $html): string
{
    $allowed = '<p><br><strong><em><u><h2><h3><h4><ul><ol><li><blockquote><a>';
    return strip_tags(trim($html), $allowed);
}

/* --- AJOUT / MODIFICATION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
        redirect($pageUrl);
    }

    $isEdit = !empty($_POST['id']) && \Entity::isUuid((string) $_POST['id']);

    $data = [
        'title'        => trim($_POST['title'] ?? ''),
        'category'     => trim($_POST['category'] ?? 'NTIC'),
        'author'       => trim($_POST['author'] ?? '') ?: 'StarTech Academy',
        'published_at' => $_POST['published_at'] ?? date('Y-m-d'),
        'excerpt'      => trim($_POST['excerpt'] ?? ''),
        'content'      => blog_sanitize_content($_POST['content'] ?? ''),
    ];

    if (trim((string) $data['title']) === '') {
        flash_set('error', 'Le titre est obligatoire.');
        redirect($pageUrl . ($isEdit ? '&edit=' . $_POST['id'] : ''));
    }

    if (!empty($_FILES['cover']['name'])) {
        $uploaded = upload_image($_FILES['cover']);
        if ($uploaded) {
            if ($isEdit && ($old = \Blog::find($_POST['id']))) {
                \Uploader::remove($old['cover']);
            }
            $data['cover'] = $uploaded;
        } else {
            flash_set('error', 'Image de couverture refusée : max 2 Mo, JPG/PNG/WebP.');
            redirect($pageUrl . ($isEdit ? '&edit=' . $_POST['id'] : ''));
        }
    }

    if ($isEdit) {
        \Blog::update($_POST['id'], $data)
            ? flash_set('success', 'Article mis à jour avec succès.')
            : flash_set('error', 'Échec de la mise à jour.');
        redirect(PATH . '?page=dashboard-blog');
    }

    \Blog::create($data)
        ? flash_set('success', 'Article publié avec succès.')
        : flash_set('error', 'Échec de la publication : vérifiez le titre et la date.');
    redirect(PATH . '?page=dashboard-blog');
}

/* --- EDITION (GET ?edit=) --- */
$editItem = null;
if (isset($_GET['edit']) && \Entity::isUuid($_GET['edit'])) {
    $editItem = \Blog::find($_GET['edit']);
}