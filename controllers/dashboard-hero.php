<?php

require_auth();

/* ========== HERO IMAGES - CRUD ========== */
$pageUrl = PATH . '?page=dashboard-hero';

/* --- SUPPRESSION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_POST['id'] ?? '';
        $item = \Entity::isUuid((string) $id) ? \Hero::find((string) $id) : null;
        if ($item) {
            \Uploader::remove($item['url']);
            \Hero::delete((string) $id);
            flash_set('success', 'Image supprimée avec succès.');
        } else {
            flash_set('error', 'Image introuvable.');
        }
    }
    redirect($pageUrl);
}

/* --- AJOUT / MODIFICATION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
        redirect($pageUrl);
    }

    $isEdit = !empty($_POST['id']) && \Entity::isUuid((string) $_POST['id']);

    $data = [
        'title'  => trim($_POST['title'] ?? ''),
        'alt'    => trim($_POST['alt'] ?? ''),
        'active' => isset($_POST['active']) ? 1 : 0,
    ];

    /* Upload obligatoire en creation, optionnel en modification */
    if (!empty($_FILES['image']['name'])) {
        $uploaded = upload_image($_FILES['image']);
        if ($uploaded) {
            if ($isEdit && ($old = \Hero::find($_POST['id']))) {
                \Uploader::remove($old['url']);
            }
            $data['url'] = $uploaded;
        } else {
            flash_set('error', 'Image refusée : max 2 Mo, formats JPG/PNG/WebP uniquement.');
            redirect($pageUrl);
        }
    } elseif (!$isEdit) {
        flash_set('error', 'Veuillez choisir une image.');
        redirect($pageUrl);
    }

    if ($isEdit) {
        \Hero::update($_POST['id'], $data)
            ? flash_set('success', 'Image mise à jour avec succès.')
            : flash_set('error', 'Échec de la mise à jour.');
    } else {
        \Hero::create($data)
            ? flash_set('success', 'Image ajoutée avec succès.')
            : flash_set('error', 'Échec de l\'ajout : vérifiez les champs.');
    }
    redirect($pageUrl);
}

/* --- EDITION (GET ?edit=) --- */
$editItem = null;
if (isset($_GET['edit']) && \Entity::isUuid($_GET['edit'])) {
    $editItem = \Hero::find($_GET['edit']);
}

/* --- LISTE --- */
$heroes = \Hero::all('active DESC, created_at DESC');