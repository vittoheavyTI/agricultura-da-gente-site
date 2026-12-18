<?php
declare(strict_types=1);

function ag_config(): ?array {
    $file = dirname(__DIR__) . '/config.php';
    if (!is_file($file)) return null;
    $cfg = require $file;
    return is_array($cfg) ? $cfg : null;
}

function ag_db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $cfg = ag_config();
    if (!$cfg) throw new RuntimeException('Site ainda não instalado.');
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $cfg['db_host'] ?? 'localhost', (int)($cfg['db_port'] ?? 3306), $cfg['db_name'] ?? '');
    $pdo = new PDO($dsn, $cfg['db_user'] ?? '', $cfg['db_pass'] ?? '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function ag_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'path' => '/',
    ]);
    session_start();
}

function ag_csrf(): string {
    ag_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function ag_check_csrf(): bool {
    ag_session();
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return !empty($_SESSION['csrf']) && is_string($sent) && hash_equals($_SESSION['csrf'], $sent);
}

function ag_user(): ?array {
    ag_session();
    if (empty($_SESSION['user_id'])) return null;
    try {
        $st = ag_db()->prepare('SELECT id, name, email, role, active FROM ag_users WHERE id = ? AND active = 1');
        $st->execute([(int)$_SESSION['user_id']]);
        $u = $st->fetch();
        return $u ?: null;
    } catch (Throwable $e) { return null; }
}

function ag_content(): ?array {
    try {
        $row = ag_db()->query('SELECT data FROM ag_content WHERE id = 1')->fetch();
        if (!$row || empty($row['data'])) return null;
        $data = json_decode($row['data'], true);
        return is_array($data) ? $data : null;
    } catch (Throwable $e) { return null; }
}

function ag_json($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function ag_audit(string $action, ?int $userId = null): void {
    try {
        $st = ag_db()->prepare('INSERT INTO ag_audit (user_id, action, ip) VALUES (?, ?, ?)');
        $st->execute([$userId, mb_substr($action, 0, 500), $_SERVER['REMOTE_ADDR'] ?? null]);
    } catch (Throwable $e) { /* auditoria nunca derruba a operação */ }
}
