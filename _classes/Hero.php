<?php

/**
 * Images Hero affichees sur la page d'accueil.
 * Champs : url, title, alt, active
 */
class Hero extends Entity
{
    protected static function tableName(): string
    {
        return 'hero_images';
    }

    protected static function writableColumns(): array
    {
        return ['url', 'title', 'alt', 'active'];
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if (!empty($data['url']) && !is_string($data['url'])) {
            $errors['url'] = "URL d'image invalide.";
        }

        if (!empty($data['title'])) {
            $title = str_secur($data['title']);
            if (mb_strlen($title) > 255) {
                $errors['title'] = "Le titre ne doit pas depasser 255 caracteres.";
            }
        }

        if (!empty($data['alt']) && mb_strlen(str_secur($data['alt'])) > 255) {
            $errors['alt'] = "Le texte alternatif ne doit pas depasser 255 caracteres.";
        }

        if (isset($data['active']) && !in_array((int) $data['active'], [0, 1], true)) {
            $errors['active'] = "Valeur active invalide.";
        }

        return $errors;
    }
}
