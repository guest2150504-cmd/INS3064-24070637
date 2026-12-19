<?php
class Upload {
    const DIR = __DIR__.'/../../public/uploads/';
    static function save(array $file): ?string {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) return null;
        if ($error !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])
            || filesize($file['tmp_name']) > 2097152)
            throw new DomainException('Upload failed. Choose an image up to 2 MB.');
        $path = $file['tmp_name'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $types = ['jpg'=>'image/jpeg','jpeg'=>'image/jpeg','gif'=>'image/gif','png'=>'image/png'];
        if (!isset($types[$ext]) || finfo_file(finfo_open(FILEINFO_MIME_TYPE), $path) !== $types[$ext]
            || (@getimagesize($path)['mime'] ?? '') !== $types[$ext])
            throw new DomainException('Select a real JPEG, PNG or GIF with a matching extension.');
        $name = bin2hex(random_bytes(16)).'.'.$ext;
        if (!move_uploaded_file($path, self::DIR.$name)) throw new DomainException('Cannot save image. Check uploads folder permissions.');
        return $name;
    }
    static function remove(?string $name): void {
        if ($name && preg_match('/^[0-9a-f]{32}\.(jpe?g|png|gif)$/D',$name) && is_file(self::DIR.$name))
            @unlink(self::DIR.$name);
    }
}
