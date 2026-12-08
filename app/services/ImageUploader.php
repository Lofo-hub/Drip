<?php

class ImageUploader
{
    private const MAX_BYTES = 2 * 1024 * 1024;   // 2 Mo, comme la valeur par défaut upload_max_filesize de PHP
    private const ALLOWED = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public static function dir(): string
    {
        return __DIR__ . '/../../public/uploads/products';
    }

    // Contrôle le fichier envoyé. Retourne ['status' => 'none'|'ok', 'error' => '...', ...]
    public static function check(?array $file): array
    {
        $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($file === null || $err === UPLOAD_ERR_NO_FILE) {
            return ['status' => 'none', 'error' => ''];
        }
        if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
            return ['status' => 'error', 'error' => 'Image trop lourde (2 Mo maximum).'];
        }
        if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return ['status' => 'error', 'error' => "L'envoi de l'image a échoué. Veuillez réessayer."];
        }
        if ($file['size'] > self::MAX_BYTES) {
            return ['status' => 'error', 'error' => 'Image trop lourde (2 Mo maximum).'];
        }

        // Le type est lu dans le contenu du fichier, pas dans le nom ni dans ce que déclare le navigateur
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::ALLOWED[$mime])) {
            return ['status' => 'error', 'error' => 'Format non accepté (JPEG, PNG ou WebP uniquement).'];
        }
        if (@getimagesize($file['tmp_name']) === false) {
            return ['status' => 'error', 'error' => "Le fichier n'est pas une image valide."];
        }

        return ['status' => 'ok', 'error' => '', 'ext' => self::ALLOWED[$mime], 'tmp' => $file['tmp_name']];
    }

    // Enregistre l'image et retourne son nom de fichier (aléatoire)
    public static function save(array $checked): string
    {
        $dir = self::dir();
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = bin2hex(random_bytes(16)) . '.' . $checked['ext'];
        if (!move_uploaded_file($checked['tmp'], $dir . '/' . $name)) {
            throw new RuntimeException("Impossible d'enregistrer l'image.");
        }
        return $name;
    }

    public static function delete(?string $name): void
    {
        // On ne supprime que des noms qu'on a générés nous-mêmes
        if ($name !== null && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name)) {
            $path = self::dir() . '/' . $name;
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}