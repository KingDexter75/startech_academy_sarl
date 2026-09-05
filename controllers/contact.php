<?php

/* ========== CONTACT PAGE ========== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        flash_set('error', "Session expirée, veuillez réessayer.");
    } else {
        $author  = trim($_POST['name'] ?? '');
        $email   = trim((string) ($_POST['email'] ?? ''));
        $message = trim($_POST['message'] ?? '');

        // Informations complementaires (telephone, domaine, budget, duree)
        // ajoutees au corps du message
        $extras = [];
        foreach (['phone' => 'Téléphone', 'project_type' => "Domaine d'intérêt", 'budget' => 'Budget estimé', 'timeline' => 'Durée du programme'] as $field => $label) {
            if (!empty($_POST[$field])) {
                $extras[] = $label . ' : ' . trim($_POST[$field]);
            }
        }
        if (!empty($extras)) {
            $message .= "\n\n--- Informations complémentaires ---\n" . implode("\n", $extras);
        }

        $errors = \Commentaire::validate([
            'author'  => $author,
            'email'   => $email,
            'message' => $message,
        ]);

        if (!empty($errors)) {
            flash_set('error', implode(' ', $errors));
        } elseif (\Commentaire::create([
            'author'       => $author,
            'email'        => $email,
            'message'      => $message,
            'comment_date' => date('Y-m-d'),
            'approved'     => 0, // moderation avant affichage public
        ]) !== null) {
            flash_set('success', "Votre message a bien été envoyé ! Notre équipe vous recontactera très vite.");
            redirect(PATH . "?page=contact");
        } else {
            flash_set('error', "Une erreur est survenue lors de l'envoi. Veuillez réessayer.");
        }
    }
}
