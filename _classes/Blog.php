<?php

/**
 * Articles de blog.
 * Champs : title, category, author, published_at, excerpt, content, cover
 */
class Blog extends Entity
{
    protected static function tableName(): string
    {
        return 'blogs';
    }

    protected static function writableColumns(): array
    {
        return ['title', 'category', 'author', 'published_at', 'excerpt', 'content', 'cover'];
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['title']) || trim((string) $data['title']) === '') {
            $errors['title'] = "Le titre est obligatoire.";
        } elseif (mb_strlen(str_secur($data['title'])) > 255) {
            $errors['title'] = "Le titre ne doit pas depasser 255 caracteres.";
        }

        if (!empty($data['category']) && mb_strlen(str_secur($data['category'])) > 100) {
            $errors['category'] = "La categorie ne doit pas depasser 100 caracteres.";
        }

        if (!empty($data['author']) && mb_strlen(str_secur($data['author'])) > 191) {
            $errors['author'] = "Le nom d'auteur est trop long.";
        }

        // Date : format ISO attendu (YYYY-MM-DD)
        if (!empty($data['published_at'])) {
            $d = \DateTime::createFromFormat('Y-m-d', (string) $data['published_at']);
            if (!$d || $d->format('Y-m-d') !== (string) $data['published_at']) {
                $errors['published_at'] = "Date invalide (format attendu : AAAA-MM-JJ).";
            }
        }

        return $errors;
    }

    /** Articles tries par date de publication decroissante */
    public static function latest(int $limit = 20): array
    {
        $limit = max(1, min(100, (int) $limit));
        $stmt = self::db()->prepare(
            "SELECT * FROM " . self::tableName() . " ORDER BY published_at DESC LIMIT $limit"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** Articles de la meme categorie, hors article courant */
    public static function related(string $category, string $excludeId, int $limit = 3): array
    {
        if (!static::isUuid($excludeId)) {
            return [];
        }
        $limit = max(1, min(10, (int) $limit));
        $stmt = self::db()->prepare(
            "SELECT * FROM " . self::tableName()
            . " WHERE category = :cat AND id != :excl"
            . " ORDER BY published_at DESC LIMIT $limit"
        );
        $stmt->execute([':cat' => $category, ':excl' => $excludeId]);
        return $stmt->fetchAll();
    }
}
