<?php
/** Cover image upload with size, MIME-type and image-content checks. */

const MAX_COVER_BYTES = 2097152; // 2 MB
const COVER_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

function cover_dir(): string
{
    return dirname(__DIR__) . '/uploads/covers';
}

/** Returns the stored file name, or null when no file was chosen. */
function save_cover(string $field): ?string
{
    $file = $_FILES[$field] ?? null;
    if ($file === null || !is_int($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > MAX_COVER_BYTES) {
        throw new LibraryException('Cover image must be 2 MB or smaller.');
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        throw new LibraryException('The cover image could not be uploaded.');
    }
    // Trust the file contents, never the client's name or Content-Type.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $info = @getimagesize($file['tmp_name']);
    if (!isset(COVER_TYPES[$mime]) || $info === false || $info['mime'] !== $mime) {
        throw new LibraryException('Cover must be a JPG, PNG or WEBP image.');
    }
    if ($info[0] > 4000 || $info[1] > 4000) {
        throw new LibraryException('Cover dimensions must not exceed 4000 x 4000 pixels.');
    }
    $name = bin2hex(random_bytes(16)) . '.' . COVER_TYPES[$mime];
    if (!move_uploaded_file($file['tmp_name'], cover_dir() . '/' . $name)) {
        throw new LibraryException('Could not save the image. Check that uploads/covers is writable.');
    }
    return $name;
}

function delete_cover(?string $name): void
{
    if ($name && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $name)) {
        $path = cover_dir() . '/' . $name;
        if (is_file($path)) {
            unlink($path);
        }
    }
}
