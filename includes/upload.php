<?php
/* ==========================================================================
   includes/upload.php — secure image uploads.
   Checks: upload error, size, real image content (getimagesize), real MIME
   (finfo, not the browser's), extension from MIME. Stored under a generated
   unique name; uploads folders get an .htaccess that blocks script execution.
   ========================================================================== */
function save_image(array $file, string $folder): string   // $folder: businesses | products
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) json_response(false, 'The image could not be uploaded. Please try again.', [], 422);
    if ($file['size'] > IMAGE_MAX_MB * 1048576) json_response(false, 'Image must be ' . IMAGE_MAX_MB . 'MB or smaller.', [], 422);
    if (!@getimagesize($file['tmp_name'])) json_response(false, 'That file is not a valid image.', [], 422);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) json_response(false, 'Only JPG, PNG or WEBP images are allowed.', [], 422);

    $dir = __DIR__ . '/../assets/uploads/' . $folder;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $guard = __DIR__ . '/../assets/uploads/.htaccess';
    if (!file_exists($guard)) file_put_contents($guard, "<FilesMatch \"\\.(php|phtml|phar|php[0-9])$\">\n  Require all denied\n</FilesMatch>\n");

    $name = rtrim($folder, 's') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;     // original filename is never used
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) json_response(false, 'Unable to save the image.', [], 500);
    return 'assets/uploads/' . $folder . '/' . $name;
}

/** Delete a previously saved upload (only paths inside assets/uploads are ever touched). */
function delete_upload(?string $rel): void
{
    if (!$rel || strpos($rel, 'assets/uploads/') !== 0 || strpos($rel, '..') !== false) return;
    $path = __DIR__ . '/../' . $rel;
    if (is_file($path)) @unlink($path);
}

/* ==========================================================================
   ACADEMIC DOCUMENTS (Phase 5) — stored OUTSIDE the public web folder in
   /storage/resources (blocked by .htaccess) and served only through
   api/resources/download.php, which checks access (Free / Premium).
   ========================================================================== */
const DOC_TYPES = [   // extension => acceptable MIME types reported by the file contents
    'pdf'  => ['application/pdf'],
    'doc'  => ['application/msword', 'application/CDFV2', 'application/x-ole-storage'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
    'ppt'  => ['application/vnd.ms-powerpoint', 'application/CDFV2', 'application/x-ole-storage'],
    'pptx' => ['application/vnd.openxmlformats-officedocument.presentationml.presentation'],
];

/** Validate + store a document. Returns ['stored' => unique name, 'original' => display name]. */
function save_document(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) json_response(false, 'The file could not be uploaded. Please try again.', [], 422);
    if ($file['size'] > FILE_MAX_MB * 1048576) json_response(false, 'File must be ' . FILE_MAX_MB . 'MB or smaller.', [], 422);
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!isset(DOC_TYPES[$ext])) json_response(false, 'Allowed formats: PDF, DOC, DOCX, PPT, PPTX.', [], 422);

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);               // real content type, not the browser's claim
    $ok = in_array($mime, DOC_TYPES[$ext], true);
    if (!$ok && in_array($ext, ['docx', 'pptx'], true) && in_array($mime, ['application/zip', 'application/octet-stream'], true)) {
        $zip = new ZipArchive();                                                     // some servers report Office files as plain zip
        $ok = $zip->open($file['tmp_name']) === true && $zip->locateName($ext === 'docx' ? 'word/document.xml' : 'ppt/presentation.xml') !== false;
        $zip->close();
    }
    if (!$ok) json_response(false, 'The file content does not match its type.', [], 422);

    $dir = __DIR__ . '/../storage/resources';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $stored = 'material_' . bin2hex(random_bytes(8)) . '.' . $ext;                  // original filename is kept only for display
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $stored)) json_response(false, 'Unable to save the file.', [], 500);
    return ['stored' => $stored, 'original' => mb_substr(basename($file['name']), 0, 200)];
}
function delete_document(?string $stored): void
{
    if ($stored && preg_match('/^[a-z_0-9]+\.[a-z]+$/', $stored) && is_file($p = __DIR__ . '/../storage/resources/' . $stored)) @unlink($p);
}
