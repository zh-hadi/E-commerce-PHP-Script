<?php

declare(strict_types=1);
function upload_site_image(array $file, ?string $old = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $old;
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || ($file['size'] ?? 0) > 5 * 1024 * 1024) throw new RuntimeException('Image upload failed or exceeds 5 MB.');
    $tmp = $file['tmp_name'] ?? '';
    if (!$tmp || !is_uploaded_file($tmp)) throw new RuntimeException('Invalid uploaded image.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($types[$mime]) || @getimagesize($tmp) === false) throw new RuntimeException('Only valid JPG, PNG and WEBP images are allowed.');
    $dir = BASE_PATH . '/uploads/site';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) throw new RuntimeException('Unable to create upload directory.');
    $name = 'site_' . bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($tmp, $dir . '/' . $name)) throw new RuntimeException('Could not save image.');
    if ($old) {
        $oldPath = $dir . '/' . basename($old);
        if (is_file($oldPath)) @unlink($oldPath);
    }
    return $name;
}
