<?php

/**
 * Membres de l'equipe StarTech Academy.
 * Champs : name, role, whatsapp, phone, bio, image
 */
class Equipe extends Entity
{
    protected static function tableName(): string
    {
        return 'equipes';
    }

    protected static function writableColumns(): array
    {
        return ['name', 'role', 'whatsapp', 'phone', 'bio', 'image'];
    }

    public static function validate(array $data): array
    {
        $errors = [];

        if (empty($data['name']) || trim((string) $data['name']) === '') {
            $errors['name'] = "Le nom du membre est obligatoire.";
        } elseif (mb_strlen(str_secur($data['name'])) > 191) {
            $errors['name'] = "Le nom est trop long.";
        }

        if (!empty($data['role']) && mb_strlen(str_secur($data['role'])) > 191) {
            $errors['role'] = "La fonction est trop longue.";
        }

        foreach (['whatsapp', 'phone'] as $field) {
            if (!empty($data[$field])) {
                $tel = preg_replace('/[\s.\-\(\)]/', '', (string) $data[$field]);
                if (!preg_match('/^\+?[0-9]{8,15}$/', $tel)) {
                    $errors[$field] = "Numero de telephone invalide.";
                }
            }
        }

        return $errors;
    }
}
