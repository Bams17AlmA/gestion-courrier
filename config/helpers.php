<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: /gestion-courrier/' . ltrim($path, '/'));
    exit;
}

function url(string $path = ''): string
{
    return '/gestion-courrier/' . ltrim($path, '/');
}

function formatDate(?string $date): string
{
    if (!$date) return '—';
    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y', $timestamp) : '—';
}

function formatDateTime(?string $date): string
{
    if (!$date) return '—';
    $timestamp = strtotime($date);
    return $timestamp ? date('d/m/Y à H:i', $timestamp) : '—';
}

function statusLabel(?string $status): string
{
    return match ($status) {
        'en_attente' => 'En attente', 'en_cours' => 'En cours', 'traite' => 'Traité',
        'archive' => 'Archivé', 'brouillon' => 'Brouillon', 'valide' => 'Validé',
        'envoye' => 'Envoyé', 'transmis' => 'Transmis', 'recu' => 'Reçu',
        'en_traitement' => 'En traitement', 'termine' => 'Terminé',
        default => ucfirst(str_replace('_', ' ', (string) $status)),
    };
}

function statusClass(?string $status): string
{
    return match ($status) {
        'traite', 'valide', 'envoye', 'termine', 'recu' => 'success',
        'en_cours', 'en_traitement', 'transmis' => 'info',
        'urgente', 'tres_urgente', 'tres_urgent' => 'danger',
        'archive' => 'muted',
        default => 'warning',
    };
}

function urgencyLabel(?string $urgency): string
{
    return match ($urgency) { 'urgente' => 'Urgente', 'tres_urgente' => 'Très urgente', default => 'Normale' };
}

function flash(string $key, ?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) { $_SESSION['_flash'][$key] = ['message' => $message, 'type' => $type]; return null; }
    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function csrfToken(): string
{
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['_csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Votre session de formulaire a expiré. Revenez en arrière et réessayez.');
    }
}

function getAppParams(): array
{
    try {
        $result = getDBConnection()->query('SELECT * FROM parametres ORDER BY id DESC LIMIT 1')->fetch();
        return $result ?: ['nom_direction' => 'Gestion Courrier', 'annee_administrative' => date('Y')];
    } catch (Throwable) {
        return ['nom_direction' => 'Gestion Courrier', 'annee_administrative' => date('Y')];
    }
}

function generateMailNumber(string $type, ?int $year = null): string
{
    $configured = getAppParams();
    $fallback = strtolower($type) === 'entrant' ? 'CE' : 'CS';
    $prefix = strtoupper((string) ($configured[strtolower($type) === 'entrant' ? 'prefixe_entrant' : 'prefixe_sortant'] ?? $fallback));
    $prefix = preg_replace('/[^A-Z0-9]/', '', $prefix) ?: $fallback;
    $year = $year ?? (int) date('Y');
    $table = strtolower($type) === 'entrant' ? 'courriers_entrants' : 'courriers_sortants';
    $stmt = getDBConnection()->prepare("SELECT numero FROM {$table} WHERE numero LIKE :pattern ORDER BY id DESC LIMIT 1");
    $stmt->execute(['pattern' => $prefix . '-' . $year . '-%']);
    $last = $stmt->fetchColumn();
    $sequence = $last && preg_match('/-(\\d+)$/', (string) $last, $matches) ? ((int) $matches[1]) + 1 : 1;
    return sprintf('%s-%d-%06d', $prefix, $year, $sequence);
}

function uploadDocument(array $file, string $folder = 'courriers'): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) throw new RuntimeException('Le document n’a pas pu être téléversé.');
    if (($file['size'] ?? 0) > 10 * 1024 * 1024) throw new RuntimeException('La taille maximale autorisée est de 10 Mo.');
    $allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/msword' => 'doc', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime])) throw new RuntimeException('Format non autorisé. Utilisez PDF, JPG, PNG, DOC ou DOCX.');
    $safeFolder = $folder === 'avatars' ? 'avatars' : 'courriers';
    $destinationDir = dirname(__DIR__) . '/uploads/' . $safeFolder;
    if (!is_dir($destinationDir) && !mkdir($destinationDir, 0775, true) && !is_dir($destinationDir)) throw new RuntimeException('Le dossier de stockage est indisponible.');
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $destinationDir . '/' . $name)) throw new RuntimeException('Le document n’a pas pu être enregistré.');
    return 'uploads/' . $safeFolder . '/' . $name;
}

function canManageCourriers(): bool { return in_array($_SESSION['role_nom'] ?? '', ['Administrateur', 'Directeur', 'Agent Courrier'], true); }
function canAdminister(): bool { return ($_SESSION['role_nom'] ?? '') === 'Administrateur'; }
function currentUserId(): int { return (int) ($_SESSION['user_id'] ?? 0); }
