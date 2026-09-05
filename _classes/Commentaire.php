<?php

/**
 * Commentaires des visiteurs.
 * Champs : author, email, message, comment_date, approved
 */
class Commentaire extends Entity
{
    protected static function tableName(): string
    {
        return 'commentaires';
    }

    protected static function writableColumns(): array
    {
        return ['author', 'email', 'message', 'comment_date', 'approved'];
    }

    public static function validate(array $data): array
    {
        /* Validation basee sur les cles presentes : permet les mises a jour
           partielles (ex. approbation -> ['approved' => 1]) tout en gardant
           les champs obligatoires lors d'un enregistrement complet. */
        $errors = [];

        if (array_key_exists('author', $data)) {
            if (trim((string) $data['author']) === '') {
                $errors['author'] = "L'auteur est obligatoire.";
            } elseif (mb_strlen(str_secur($data['author'])) > 191) {
                $errors['author'] = "Le nom d'auteur est trop long.";
            }
        }

        if (isset($data['email']) && $data['email'] !== ''
            && !filter_var((string) $data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Adresse email invalide.";
        }

        if (array_key_exists('message', $data)) {
            if (trim((string) $data['message']) === '') {
                $errors['message'] = "Le message est obligatoire.";
            } elseif (mb_strlen($data['message']) > 5000) {
                $errors['message'] = "Le message ne doit pas depasser 5000 caracteres.";
            }
        }

        if (!empty($data['comment_date'])) {
            $d = \DateTime::createFromFormat('Y-m-d', (string) $data['comment_date']);
            if (!$d || $d->format('Y-m-d') !== (string) $data['comment_date']) {
                $errors['comment_date'] = "Date invalide (format attendu : AAAA-MM-JJ).";
            }
        }

        if (isset($data['approved']) && !in_array((int) $data['approved'], [0, 1], true)) {
            $errors['approved'] = "Valeur approuvee invalide.";
        }

        return $errors;
    }

    /** Commentaires visibles publiquement (approuves uniquement) */
    public static function approved(): array
    {
        $stmt = self::db()->prepare(
            "SELECT * FROM " . self::tableName() . " WHERE approved = 1 ORDER BY comment_date DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
