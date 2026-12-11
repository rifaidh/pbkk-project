<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class AcademicPhoto
{
    private const EXTENSIONS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function store(UploadedFile $file): string
    {
        $extension = self::EXTENSIONS[$file->getMimeType()];
        $name = bin2hex(random_bytes(16)) . '.' . $extension;

        return $file->store('akademik', $name);
    }

    public function path(?string $name): ?string
    {
        if ($name === null || ! preg_match('~^akademik/[a-f0-9]{32}\.(?:jpg|png|webp)$~D', $name)) {
            return null;
        }

        $path = WRITEPATH . 'uploads/' . $name;

        return is_file($path) ? $path : null;
    }

    public function remove(?string $name): void
    {
        $path = $this->path($name);
        if ($path !== null && ! @unlink($path)) {
            log_message('error', 'Gagal menghapus foto akademik {name}.', ['name' => $name]);
        }
    }
}
