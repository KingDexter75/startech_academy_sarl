<?php

/**
 * Classe de base pour toutes les entites.
 * - ID : UUID v4 genere automatiquement
 * - Toutes les requetes passent par des requetes preparees (anti-injection SQL)
 * - Les noms de colonnes viennent UNIQUEMENT des whitelists statiques,
 *   jamais d'une entree utilisateur.
 */
abstract class Entity
{
    /** Connexion PDO partagee */
    protected static function db(): PDO
    {
        global $db;
        return $db;
    }

    /** Genere un UUID v4 conforme RFC 4122 */
    public static function uuid(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40); // version 4
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80); // variante RFC
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /** Verifie qu'une chaine est un UUID valide */
    public static function isUuid(string $value): bool
    {
        return (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i',
            $value
        );
    }

    /* ----- A implementer par chaque entite ----- */

    abstract protected static function tableName(): string;

    /** Colonnes autorisees en ecriture (whitelist) */
    abstract protected static function writableColumns(): array;

    /**
     * Validation / nettoyage des donnees avant ecriture.
     * Retourne un tableau d'erreurs (vide = valide).
     */
    abstract public static function validate(array $data): array;

    /* ----- CRUD generique ----- */

    public static function all(string $orderBy = 'created_at DESC'): array
    {
        // Ordre filtre : une ou plusieurs colonnes, chacune suivie de ASC/DESC
        // (ex. "active DESC, created_at DESC"). Sinon repli sur created_at DESC.
        if (!preg_match('/^[a-z_]+ (ASC|DESC)(, [a-z_]+ (ASC|DESC))*$/i', $orderBy)) {
            $orderBy = 'created_at DESC';
        }
        $stmt = static::db()->prepare("SELECT * FROM " . static::tableName() . " ORDER BY $orderBy");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function find(string $id): ?array
    {
        if (!static::isUuid($id)) {
            return null;
        }
        $stmt = static::db()->prepare("SELECT * FROM " . static::tableName() . " WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    /** Filtre les donnees sur la whitelist de colonnes */
    protected static function filterData(array $data): array
    {
        $allowed = array_flip(static::writableColumns());
        return array_intersect_key($data, $allowed);
    }

    /** Insere une ligne. Retourne l'UUID cree ou null en cas d'erreur. */
    public static function create(array $data): ?string
    {
        $errors = static::validate($data);
        if (!empty($errors)) {
            return null;
        }

        $data   = static::filterData($data);
        $id     = static::uuid();
        $data['id'] = $id;

        $columns      = array_keys($data);
        $placeholders = array_map(fn ($c) => ':' . $c, $columns);

        $sql = "INSERT INTO " . static::tableName()
             . " (" . implode(', ', $columns) . ")"
             . " VALUES (" . implode(', ', $placeholders) . ")";

        $params = [];
        foreach ($data as $col => $val) {
            $params[':' . $col] = $val;
        }

        $stmt = static::db()->prepare($sql);
        return $stmt->execute($params) ? $id : null;
    }

    /** Met a jour une ligne existante. */
    public static function update(string $id, array $data): bool
    {
        if (!static::isUuid($id)) {
            return false;
        }
        $errors = static::validate($data);
        if (!empty($errors)) {
            return false;
        }

        $data = static::filterData($data);
        if (empty($data)) {
            return false;
        }

        $sets   = [];
        $params = [':id' => $id];
        foreach ($data as $col => $val) {
            $sets[] = "$col = :$col";
            $params[":$col"] = $val;
        }

        $sql  = "UPDATE " . static::tableName() . " SET " . implode(', ', $sets) . " WHERE id = :id";
        $stmt = static::db()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function delete(string $id): bool
    {
        if (!static::isUuid($id)) {
            return false;
        }
        $stmt = static::db()->prepare("DELETE FROM " . static::tableName() . " WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public static function count(): int
    {
        $stmt = static::db()->prepare("SELECT COUNT(*) AS total FROM " . static::tableName());
        $stmt->execute();
        return (int) $stmt->fetch()['total'];
    }
}