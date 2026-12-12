<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use DomainException;

class ImageUpload
{
    public const MAX_BYTES = 2097152;

    public function store(?UploadedFile $file, string $directory, bool $required = true): ?string
    {
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            if ($required) {
                throw new DomainException('Pilih file gambar.');
            }
            return null;
        }

        $formats = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/webp' => ['webp'],
        ];
        if (!$file->isValid() || $file->getSize() > self::MAX_BYTES) {
            throw new DomainException('Upload gagal atau ukuran file melebihi 2 MB.');
        }
        $extensions = $formats[$file->getMimeType()] ?? [];
        if (!in_array(strtolower($file->getClientExtension()), $extensions, true)
            || @getimagesize($file->getTempName()) === false) {
            throw new DomainException('Gunakan gambar JPG, PNG, atau WebP yang valid.');
        }

        $name = bin2hex(random_bytes(16)) . '.' . $extensions[0];
        $file->move($directory, $name);
        return $name;
    }

    public function remove(string $directory, ?string $name): void
    {
        if ($name && preg_match('/\A[a-f0-9]{32}\.(jpg|png|webp)\z/', $name) && is_file($directory . $name)) {
            if (!@unlink($directory . $name)) {
                log_message('error', 'Gagal membersihkan file upload {name}', ['name' => $name]);
            }
        }
    }
}
