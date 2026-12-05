<?php
declare(strict_types=1);

const ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

function save_uploaded_image(?array $file, string $folder, int $maxBytes): array
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'name' => null, 'error' => null];
    }

    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        return ['ok' => false, 'name' => null, 'error' => 'Ảnh vượt quá giới hạn dung lượng của server.'];
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'name' => null, 'error' => 'Upload thất bại (mã lỗi ' . (int)$file['error'] . ').'];
    }

    if ($file['size'] > $maxBytes) {
        return ['ok' => false, 'name' => null, 'error' => 'Ảnh vượt quá ' . ($maxBytes / 1024 / 1024) . ' MB.'];
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_TYPES[$mime])) {
        return ['ok' => false, 'name' => null, 'error' => 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.'];
    }

    $name = bin2hex(random_bytes(16)) . '.' . ALLOWED_IMAGE_TYPES[$mime];

    $dir = __DIR__ . '/../uploads/' . $folder;
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return ['ok' => false, 'name' => null, 'error' => 'Không tạo được thư mục lưu ảnh.'];
    }
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        return ['ok' => false, 'name' => null, 'error' => 'Không lưu được ảnh.'];
    }

    return ['ok' => true, 'name' => $name, 'error' => null];
}

function delete_upload(string $folder, ?string $name): void
{
    if ($name === null || $name === '') {
        return;
    }
    $path = __DIR__ . '/../uploads/' . $folder . '/' . basename($name);
    if (is_file($path)) {
        unlink($path);
    }
}

function upload_url(string $folder, ?string $name): ?string
{
    return $name ? 'uploads/' . $folder . '/' . rawurlencode(basename($name)) : null;
}