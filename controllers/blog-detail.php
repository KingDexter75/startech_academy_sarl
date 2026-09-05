<?php

/* ========== BLOG DETAIL PAGE ========== */
$blog = null;

if (isset($_GET['id']) && \Entity::isUuid($_GET['id'])) {
    $blog = \Blog::find($_GET['id']);
}

// Si pas trouve, redirige vers liste
if (!$blog) {
    redirect(PATH . "?page=blog");
}

// Articles similaires (meme categorie, limite 3)
$related = \Blog::related((string) $blog['category'], (string) $blog['id'], 3);