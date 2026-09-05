<?php

/**
 * Projets du portfolio.
 * Champs : title, category, location, description, link, image
 */
class Portfolio extends Entity
{
    /** Categories autorisees (whitelist) */
    public const CATEGORIES = ['logiciel', 'mobile', 'formation', 'reseau'];

    protected static function tableName(): string
    {
        return 'portfolios';
    }

    protected static function writableColumns(): array
    {
        return ['title', 'category', 'location', 'description', 'link', 'image'];
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['title']) || trim((string) $data['title']) === '') {
            $errors['title'] = "Le titre est obligatoire.";
        } elseif (mb_strlen(str_secur($data['title'])) > 255) {
            $errors['title'] = "Le titre ne doit pas depasser 255 caracteres.";
        }

        if (!empty($data['category'])
            && !in_array(strtolower((string) $data['category']), self::CATEGORIES, true)) {
            $errors['category'] = "Categorie invalide.";
        }

        if (!empty($data['link'])) {
            $link = str_secur($data['link']);
            if (mb_strlen($link) > 500 || !filter_var($link, FILTER_VALIDATE_URL)) {
                $errors['link'] = "Le lien doit etre une URL valide.";
            }
        }

        if (!empty($data['location']) && mb_strlen(str_secur($data['location'])) > 255) {
            $errors['location'] = "La localisation ne doit pas depasser 255 caracteres.";
        }

        return $errors;
    }
}
