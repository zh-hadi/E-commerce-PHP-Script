<?php

declare(strict_types=1);

function handle_product_image_upload(array $file, ?string $oldFilename = null): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'filename' => $oldFilename];
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed (error code ' . (int)$file['error'] . ').'];
    }

    $maxBytes = 2 * 1024 * 1024;
    if (($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'error' => 'Image size must not exceed 2 MB.'];
    }

    $tmpName = $file['tmp_name'] ?? '';
    if ($tmpName === '' || !is_uploaded_file($tmpName)) {
        return ['ok' => false, 'error' => 'Invalid uploaded file.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpName);

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WEBP images are allowed.'];
    }

    if (@getimagesize($tmpName) === false) {
        return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
    }

    if (!is_dir(UPLOAD_PATH) && !mkdir(UPLOAD_PATH, 0755, true) && !is_dir(UPLOAD_PATH)) {
        return ['ok' => false, 'error' => 'Upload directory could not be created.'];
    }

    $newFilename = 'prod_' . bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
    $destination = UPLOAD_PATH . DIRECTORY_SEPARATOR . $newFilename;

    if (!move_uploaded_file($tmpName, $destination)) {
        return ['ok' => false, 'error' => 'Failed to save uploaded image.'];
    }

    if (!empty($oldFilename)) {
        delete_product_image($oldFilename);
    }

    return ['ok' => true, 'filename' => $newFilename];
}

function delete_product_image(?string $filename): void
{
    if (empty($filename)) {
        return;
    }
    $safeFile = basename($filename);
    $path = UPLOAD_PATH . DIRECTORY_SEPARATOR . $safeFile;
    if (is_file($path)) {
        @unlink($path);
    }
}
