<?php

/* ========== HOME PAGE ========== */
$heroes   = \Hero::all('active DESC, created_at DESC');
$equipes  = \Equipe::all('created_at ASC');
$portfolios = \Portfolio::all('created_at DESC');
$blogs    = \Blog::latest(3);
$temoignages = array_slice(\Commentaire::approved(), 0, 4);

/* --- SOUMISSION D'UN COMMENTAIRE (POST) --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'commentaire') {
    if (!csrf_verify()) {
        flash_set('error', 'Jeton de sécurité invalide, veuillez réessayer.');
    } else {
        $data = [
            'author'       => trim((string) ($_POST['author'] ?? '')),
            'email'        => trim((string) ($_POST['email'] ?? '')),
            'message'      => trim((string) ($_POST['message'] ?? '')),
            'comment_date' => date('Y-m-d'),
            'approved'     => 0,
        ];

        $errors = \Commentaire::validate($data);
        if (!empty($errors)) {
            flash_set('error', implode(' ', $errors));
        } else {
            $author = str_secur($data['author']);
            $message = str_secur($data['message']);
            $ok = \Commentaire::create([
                'author'       => $author,
                'email'        => str_secur($data['email']),
                'message'      => $message,
                'comment_date' => $data['comment_date'],
                'approved'     => 0,
            ]);
            if ($ok) {
                flash_set('success', 'Merci ! Votre commentaire a bien été envoyé et sera visible après modération.');
            } else {
                flash_set('error', 'Une erreur est survenue lors de l\'envoi du commentaire.');
            }
        }
    }
    // Redirection pour éviter le re-soumission du formulaire
    redirect(PATH . '?page=home#commentaire');
}
