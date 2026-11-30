<?php
declare(strict_types=1);

const PROPERTY_VIDEO_MAX_BYTES = 100 * 1024 * 1024;

function property_media_root(): string
{
    return dirname(__DIR__, 2);
}

function property_video_directory(): string
{
    return property_media_root()
        . DIRECTORY_SEPARATOR . 'uploads'
        . DIRECTORY_SEPARATOR . 'properties'
        . DIRECTORY_SEPARATOR . 'videos';
}

function property_upload_was_truncated(): bool
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        return false;
    }
    $length = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    return $length > 0 && $_POST === [] && $_FILES === [];
}

function store_property_video(array $file, int $propertyId): string
{
    $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
        throw new RuntimeException('The video is larger than the server upload limit. Use an MP4 or WEBM file of 100MB or less.');
    }
    if ($error !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The video could not be uploaded. Please try again.');
    }
    if ((int)($file['size'] ?? 0) > PROPERTY_VIDEO_MAX_BYTES) {
        throw new RuntimeException('Video must be 100MB or smaller.');
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string)$file['tmp_name']) ?: '';
    $allowed = [
        'video/mp4' => 'mp4',
        'video/webm' => 'webm',
        'video/x-m4v' => 'mp4',
    ];
    $ext = $allowed[$mime] ?? null;
    $original = strtolower((string)($file['name'] ?? ''));
    if ($ext === null && $mime === 'application/octet-stream') {
        if (str_ends_with($original, '.mp4')) {
            $ext = 'mp4';
        } elseif (str_ends_with($original, '.webm')) {
            $ext = 'webm';
        }
    }
    if ($ext === null) {
        throw new RuntimeException('Only MP4 and WEBM video is accepted.');
    }

    $dir = property_video_directory();
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        throw new RuntimeException('Unable to create the video upload directory.');
    }

    $stored = 'property-' . $propertyId . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file((string)$file['tmp_name'], $dir . DIRECTORY_SEPARATOR . $stored)) {
        throw new RuntimeException('Video upload failed.');
    }

    return 'uploads/properties/videos/' . $stored;
}

function delete_property_file(?string $relative): void
{
    if ($relative === null || $relative === '' || str_contains($relative, '..')) {
        return;
    }
    if (!str_starts_with($relative, 'uploads/properties/')) {
        return;
    }
    $path = property_media_root() . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    if (is_file($path)) {
        @unlink($path);
    }
}
