<?php

/**
 * Utilisateurs de l'administration.
 * - Mots de passe TOUJOURS hashes avec password_hash() avant insertion
 * - Admin par defaut cree automatiquement au premier lancement
 */
class User extends Entity
{
    private const DEFAULT_ADMIN_EMAIL    = 'admin@startech-academy.com';
    private const DEFAULT_ADMIN_PASSWORD = 'St@rtech-acad$my2021';

    protected static function tableName(): string
    {
        return 'users';
    }

    protected static function writableColumns(): array
    {
        return ['email', 'password', 'role'];
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['email']) || !filter_var((string) $data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Adresse email invalide.";
        } elseif (!empty(self::emailExists((string) $data['email']))) {
            // Unicite : on ignore l'utilisateur en cours de modification
            if (!isset($data['id']) || self::emailExists((string) $data['email'])['id'] !== $data['id']) {
                $errors['email'] = "Cet email est deja utilise.";
            }
        }

        // Le mot de passe n'est verifie que s'il est fourni (creation ou changement)
        if (isset($data['password']) && $data['password'] !== '') {
            if (mb_strlen((string) $data['password']) < 8) {
                $errors['password'] = "Le mot de passe doit contenir au moins 8 caracteres.";
            }
        }

        if (!empty($data['role'])
            && !in_array((string) $data['role'], ['admin', 'editor'], true)) {
            $errors['role'] = "Role invalide.";
        }

        return $errors;
    }

    /** Hache un mot de passe en clair (bcrypt/argon2 selon le serveur) */
    public static function hashPassword(string $plain): string
    {
        return password_hash($plain, PASSWORD_DEFAULT);
    }

    /**
     * Creation : le mot de passe recu en clair est hashé AVANT sauvegarde.
     * Retourne l'UUID du nouvel utilisateur ou null.
     */
    public static function create(array $data): ?string
    {
        if (empty($data['password'])) {
            return null; // un utilisateur doit toujours avoir un mot de passe
        }
        $data['password'] = self::hashPassword((string) $data['password']);
        return parent::create($data);
    }

    /**
     * Modification : si un nouveau mot de passe est fourni il est hashé,
     * sinon la colonne reste inchangee.
     */
    public static function update(string $id, array $data): bool
    {
        if (isset($data['password'])) {
            if ($data['password'] === '') {
                unset($data['password']);
            } else {
                $data['password'] = self::hashPassword((string) $data['password']);
            }
        }
        return parent::update($id, $data);
    }

    /* ----- Acces / authentification ----- */

    public static function findByEmail(string $email): ?array
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }
        $stmt = self::db()->prepare("SELECT * FROM " . self::tableName() . " WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public static function emailExists(string $email): ?array
    {
        return self::findByEmail($email);
    }

    /**
     * Connexion : verifie le hash puis securise la session.
     * Protection contre les attaques par force brute : compteur d'echecs et verrouillage.
     */
    public static function login(string $email, string $password): bool
    {
        $user = self::findByEmail(trim(strtolower($email)));

        if (!$user || !password_verify($password, $user['password'])) {
            // Initialisation du compteur d'echecs si non existe
            if (!isset($_SESSION['login_fails'])) {
                $_SESSION['login_fails'] = 0;
                $_SESSION['login_fail_time'] = 0;
            }

            $_SESSION['login_fails']++;
            $_SESSION['login_fail_time'] = time();

            // Verrouillage pendant 24h si 6 echecs d'affile
            if ($_SESSION['login_fails'] >= 6) {
                $_SESSION['login_banned_until'] = time() + 86400; // 24h
                flash_set('error', 'Trop de tentatives echouees. Vous devrez ressayer demain.');
                return false;
            }

            // Temporisation pour ralentir les attaques par dictionnaire
            usleep(random_int(200000, 500000));
            return false;
        }

        // Reinitialisation du compteur en cas de succes
        $_SESSION['login_fails'] = 0;
        $_SESSION['login_fail_time'] = 0;
        unset($_SESSION['login_banned_until']);

        session_regenerate_id(true); // fixe la session (anti-fixation)

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['email']    = $user['email'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['login_at'] = time();

        // Re-hachage transparent si l'algorithme PHP a evolue
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            self::update($user['id'], ['password' => $password]);
        }

        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']) && self::isUuid((string) $_SESSION['user_id']);
    }

    public static function isAdmin(): bool
    {
        return self::isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
    }

    public static function current(): ?array
    {
        return self::isLoggedIn() ? self::find($_SESSION['user_id']) : null;
    }

    /**
     * Cree ou met a jour l'administrateur par defaut :
     * admin@startech-academy.com / St@rtech-acad$my2021 (hashǸ)
     */
    public static function seedDefaultAdmin(): void
    {
        $hashed = self::hashPassword(self::DEFAULT_ADMIN_PASSWORD);
        $stmt = self::db()->prepare(
            "INSERT INTO " . self::tableName()
            . " (id, email, password, role)"
            . " VALUES (:id, :email, :password, 'admin')"
            . " ON DUPLICATE KEY UPDATE password = :password, role = 'admin'"
        );
        $stmt->execute([
            ':id'       => self::uuid(),
            ':email'    => self::DEFAULT_ADMIN_EMAIL,
            ':password' => $hashed,
        ]);
    }
}