<?php

require_auth();

/* ========== EQUIPE - CRUD ========== */
$pageUrl = PATH . '?page=dashboard-equipe';

/* --- SUPPRESSION (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide.');
    } else {
        $id = $_POST['id'] ?? '';
        $item = \Entity::isUuid((string) $id) ? \Equipe::find((string) $id) : null;
        if ($item) {
            \Uploader::remove($item['image']);
            \Equipe::delete((string) $id);
            flash_set('success', 'Membre supprimé avec succès.');
        } else {
            flash_set('error', 'Membre introuvable.');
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
        'name'     => trim($_POST['name'] ?? ''),
        'role'     => trim($_POST['role'] ?? ''),
        'whatsapp' => trim($_POST['whatsapp'] ?? ''),
        'phone'    => trim($_POST['phone'] ?? ''),
        'bio'      => trim($_POST['bio'] ?? ''),
    ];

    if (trim((string) $data['name']) === '') {
        flash_set('error', 'Le nom du membre est obligatoire.');
        redirect($pageUrl . ($isEdit ? '&edit=' . $_POST['id'] : ''));
    }

    if (!empty($_FILES['image']['name'])) {
        $uploaded = upload_image($_FILES['image']);
        if ($uploaded) {
            if ($isEdit && ($old = \Equipe::find($_POST['id']))) {
                \Uploader::remove($old['image']);
            }
            $data['image'] = $uploaded;
        } else {
            flash_set('error', 'Photo refusée : max 2 Mo, formats JPG/PNG/WebP uniquement.');
            redirect($pageUrl . ($isEdit ? '&edit=' . $_POST['id'] : ''));
        }
    }

    if ($isEdit) {
        \Equipe::update($_POST['id'], $data)
            ? flash_set('success', 'Membre mis à jour avec succès.')
            : flash_set('error', 'Échec de la mise à jour.');
    } else {
        \Equipe::create($data)
            ? flash_set('success', 'Membre ajouté avec succès.')
            : flash_set('error', 'Échec de l\'ajout : vérifiez les champs.');
    }
    redirect($pageUrl);
}

/* --- EDITION (GET ?edit=) --- */
$editItem = null;
if (isset($_GET['edit']) && \Entity::isUuid($_GET['edit'])) {
    $editItem = \Equipe::find($_GET['edit']);
}

/* --- LISTE --- */
$equipes = \Equipe::all('created_at ASC');