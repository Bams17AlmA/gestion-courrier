<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';
requireLogin();
$relative = ltrim(str_replace(['..', '\\'], '', (string) ($_GET['path'] ?? '')), '/');
if (!preg_match('#^uploads/(courriers|avatars)/[a-f0-9]{32}\.(pdf|jpg|jpeg|png|webp|doc|docx)$#i', $relative)) { http_response_code(403); exit('Fichier non autorisé.'); }
$base = realpath(__DIR__ . '/../uploads');
$full = realpath(__DIR__ . '/../' . $relative);
if (!$base || !$full || !str_starts_with($full, $base . DIRECTORY_SEPARATOR) || !is_file($full)) { http_response_code(404); exit('Fichier introuvable.'); }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($full) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . (string) filesize($full));
header('Content-Disposition: inline; filename="' . basename($full) . '"');
header('X-Content-Type-Options: nosniff');
readfile($full);
