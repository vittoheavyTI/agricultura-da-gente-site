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
        if (!is_array($data)) return null;
        // Migração única: se ainda há mídia base64 no banco, externaliza e
        // regrava enxuto, para as próximas visitas não lerem MBs do MySQL.
        if (strpos($row['data'], 'data:') !== false) {
            $clean = ag_externalize_media($data);
            $json = json_encode($clean, JSON_UNESCAPED_UNICODE);
            if (is_string($json) && strlen($json) < strlen($row['data'])) {
                try {
                    ag_db()->prepare('UPDATE ag_content SET data = ? WHERE id = 1 AND data = ?')
                        ->execute([$json, $row['data']]);
                } catch (Throwable $e) { /* leitura segue com a versão limpa */ }
                return $clean;
            }
        }
        return $data;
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

/* Latência: mídia embutida em base64 no conteúdo do banco duplicava o HTML
   (produção servia ~7,3 MB por visita, sem cache). Extrai cada data URI
   para arquivo em uploads/media/<hash>.<ext> (cacheável, imutável pelo
   hash) e troca a referência pela URL. Idempotente. */
function ag_externalize_media($data) {
    if (is_string($data)) {
        if (strpos($data, 'data:') === false) return $data;
        return preg_replace_callback(
            '#data:(image/(?:png|jpeg|webp|gif|avif)|video/(?:mp4|webm));base64,([A-Za-z0-9+/=]+)#',
            static function (array $m): string {
                $ext = ['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp',
                        'image/gif'=>'gif','image/avif'=>'avif',
                        'video/mp4'=>'mp4','video/webm'=>'webm'][$m[1]] ?? null;
                if (!$ext) return $m[0];
                $raw = base64_decode($m[2], true);
                if ($raw === false || $raw === '' || strlen($raw) > 25 * 1024 * 1024) return $m[0];
                if (strpos($m[1], 'image/') === 0 && @getimagesizefromstring($raw) === false) return $m[0];
                $dir = dirname(__DIR__) . '/uploads/media';
                if (!is_dir($dir) && !@mkdir($dir, 0755, true)) return $m[0];
                $name = substr(hash('sha256', $raw), 0, 20) . '.' . $ext;
                $path = $dir . '/' . $name;
                if (!is_file($path)) {
                    $tmp = $path . '.tmp' . getmypid();
                    if (@file_put_contents($tmp, $raw) === false) return $m[0];
                    @chmod($tmp, 0644);
                    if (!@rename($tmp, $path)) { @unlink($tmp); if (!is_file($path)) return $m[0]; }
                }
                return 'uploads/media/' . $name;
            },
            $data
        );
    }
    if (is_array($data)) {
        foreach ($data as $k => $v) $data[$k] = ag_externalize_media($v);
    }
    return $data;
}
