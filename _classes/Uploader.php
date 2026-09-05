<?php

/**
 * Securisation de l'envoi de fichiers.
 *
 * Mesures appliquees :
 * - Verification du code d'erreur PHP
 * - Limite de taille
 * - Type MIME reel detecte avec finfo (jamais celui envoye par le client)
 * - Extension deduite du MIME reel (liste blanche)
 * - Nom de fichier aleatoire genere par le serveur (anti path-traversal)
 * - Deplacement via move_uploaded_file uniquement
 */
class Uploader
{
    /** 2 Mo maximum */
    public const MAX_SIZE = 2 * 1024 * 1024;

    /** Types d'images acceptes => extension associee */
    private const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    private const UPLOAD_DIR = __DIR__ . DIRECTORY_SEPARATOR . '..'
                             . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads';

    /**
     * Telecharge une image et retourne le chemin relatif a stocker en base
     * (ex. "assets/uploads/ab12...jpg"), ou null si le fichier est refuse.
     */
    public static function image(array $file): ?string
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            return null; // parametre corrompu
        }

        // 1. Code d'erreur PHP
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // 2. Taille
        if ($file['size'] < 1 || $file['size'] > self::MAX_SIZE) {
            return null;
        }

        // 3. Le fichier est-il bien passe par HTTP POST ?
        if (!is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        // 4. Type MIME REEL (finfo lit les octets du fichier)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!isset(self::IMAGE_MIMES[$mime])) {
            return null; // type non autorise
        }

        // 5. Verifie que c'est une vraie image valide
        if (@getimagesize($file['tmp_name']) === false) {
            return null;
        }

        // 6. Nom ALEATOIRE + extension derivee du MIME reel
        $name = bin2hex(random_bytes(16)) . '.' . self::IMAGE_MIMES[$mime];

        if (!is_dir(self::UPLOAD_DIR) && !mkdir(self::UPLOAD_DIR, 0755, true)) {
            return null;
        }

        $target = self::UPLOAD_DIR . DIRECTORY_SEPARATOR . $name;

        if (!move_uploaded_file($file['tmp_name'], $target)) {
            return null;
        }
        @chmod($target, 0644);

        return 'assets/uploads/' . $name;
    }

    /**
     * Supprime physiquement un fichier uploade (lorsqu'une entite est supprimee).
     * Refuse tout chemin sortant du dossier uploads.
     */
    public static function remove(?string $relativePath): bool
    {
        if (!$relativePath || !str_starts_with($relativePath, 'assets/uploads/')) {
            return false;
        }
        $real = realpath(__DIR__ . '/..' . '/' . $relativePath);
        $base = realpath(self::UPLOAD_DIR);
        if ($real === false || $base === false || !str_starts_with($real, $base)) {
            return false; // tentative de sortie du dossier
        }
        return is_file($real) ? @unlink($real) : false;
    }
}
