<?php

require_auth();

/* ========== PORTFOLIO - CRUD ========== */
$pageUrl = PATH . '?page=dashboard-portfolio';

/* --- SUPPRESSION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_POST['id'] ?? '';
        $item = \Entity::isUuid((string) $id) ? \Portfolio::find((string) $id) : null;
        if ($item) {
            \Uploader::remove($item['image']);
            \Portfolio::delete((string) $id);
            flash_set('success', 'Projet supprimé avec succès.');
        } else {
            flash_set('error', 'Projet introuvable.');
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
        'title'       => trim($_POST['title'] ?? ''),
        'category'    => in_array($_POST['category'] ?? '', \Portfolio::CATEGORIES, true) ? $_POST['category'] : 'logiciel',
        'location'    => trim($_POST['location'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'link'        => trim($_POST['link'] ?? ''),
    ];

    if (!empty($_FILES['image']['name'])) {
        $uploaded = upload_image($_FILES['image']);
        if ($uploaded) {
            if ($isEdit && ($old = \Portfolio::find($_POST['id']))) {
                \Uploader::remove($old['image']);
            }
            $data['image'] = $uploaded;
        } else {
            flash_set('error', 'Image refusée : max 2 Mo, formats JPG/PNG/WebP uniquement.');
            redirect($pageUrl);
        }
    }

    if ($isEdit) {
        \Portfolio::update($_POST['id'], $data)
            ? flash_set('success', 'Projet mis à jour avec succès.')
            : flash_set('error', 'Échec de la mise à jour : vérifiez les champs.');
    } else {
        \Portfolio::create($data)
            ? flash_set('success', 'Projet ajouté avec succès.')
            : flash_set('error', 'Échec de l\'ajout : le titre est obligatoire.');
    }
    redirect($pageUrl);
}

/* --- EDITION (GET ?edit=) --- */
$editItem = null;
if (isset($_GET['edit']) && \Entity::isUuid($_GET['edit'])) {
    $editItem = \Portfolio::find($_GET['edit']);
}

/* --- LISTE --- */
$portfolios = \Portfolio::all('created_at DESC');