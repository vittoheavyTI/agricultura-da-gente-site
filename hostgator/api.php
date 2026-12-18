<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

if (!ag_config()) ag_json(['ok' => false, 'error' => 'Site ainda não instalado.'], 503);
$action = $_GET['action'] ?? '';

if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') ag_json(['ok' => false], 405);
    if (!ag_check_csrf()) ag_json(['ok' => false, 'error' => 'Sessão expirada. Recarregue a página.'], 419);
    $in = json_decode(file_get_contents('php://input') ?: '', true) ?: [];
    $email = mb_strtolower(trim((string)($in['email'] ?? '')));
    $pass = (string)($in['password'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $db = ag_db();
    $st = $db->prepare('SELECT COUNT(*) c FROM ag_login_attempts WHERE ip = ? AND created_at > (NOW() - INTERVAL 15 MINUTE)');
    $st->execute([$ip]);
    if ((int)$st->fetch()['c'] >= 10) ag_json(['ok' => false, 'error' => 'Muitas tentativas. Aguarde 15 minutos.'], 429);
    $st = $db->prepare('SELECT id, name, email, role, password_hash FROM ag_users WHERE email = ? AND active = 1');
    $st->execute([$email]);
    $u = $st->fetch();
    if (!$u || !password_verify($pass, $u['password_hash'])) {
        $db->prepare('INSERT INTO ag_login_attempts (ip, email) VALUES (?, ?)')->execute([$ip, $email]);
        ag_json(['ok' => false, 'error' => 'E-mail ou senha incorretos.'], 401);
    }
    ag_session();
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$u['id'];
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    ag_audit('Entrou no painel', (int)$u['id']);
    ag_json(['ok' => true, 'csrf' => $_SESSION['csrf'], 'user' => [
        'id' => (string)$u['id'], 'name' => $u['name'], 'email' => $u['email'],
        'role' => $u['role'], 'active' => true,
    ]]);
}

if ($action === 'logout') {
    $u = ag_user();
    if ($u) ag_audit('Saiu do painel', (int)$u['id']);
    ag_session();
    $_SESSION = [];
    session_destroy();
    ag_json(['ok' => true]);
}

if ($action === 'save') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') ag_json(['ok' => false], 405);
    $u = ag_user();
    if (!$u) ag_json(['ok' => false, 'error' => 'Faça login para salvar.'], 401);
    if (!ag_check_csrf()) ag_json(['ok' => false, 'error' => 'Sessão expirada. Recarregue a página.'], 419);
    $raw = file_get_contents('php://input') ?: '';
    if (strlen($raw) > 8 * 1024 * 1024) ag_json(['ok' => false, 'error' => 'Conteúdo muito grande (máx. 8 MB).'], 413);
    $data = json_decode($raw, true);
    if (!is_array($data) || !isset($data['settings']) || !is_array($data['news'] ?? null)
        || !is_array($data['producers'] ?? null)) {
        ag_json(['ok' => false, 'error' => 'Conteúdo inválido.'], 422);
    }
    // Usuários do painel vivem em ag_users; não persistir a lista demonstrativa.
    unset($data['users']);
    $data = ag_externalize_media($data);
    $json = json_encode($data, JSON_UNESCAPED_UNICODE);
    $db = ag_db();
    $db->prepare('INSERT INTO ag_content (id, data, updated_by) VALUES (1, ?, ?)
                  ON DUPLICATE KEY UPDATE data = VALUES(data), updated_by = VALUES(updated_by), updated_at = NOW()')
       ->execute([$json, (int)$u['id']]);
    ag_audit('Salvou conteúdo do site', (int)$u['id']);
    ag_json(['ok' => true]);
}


if ($action === 'upload') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') ag_json(['ok' => false], 405);
    $u = ag_user();
    if (!$u) ag_json(['ok' => false, 'error' => 'Faça login para enviar arquivos.'], 401);
    if (!ag_check_csrf()) ag_json(['ok' => false, 'error' => 'Sessão expirada. Recarregue a página.'], 419);
    $f = $_FILES['file'] ?? null;
    if (!$f || ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($f['tmp_name']) || !is_uploaded_file($f['tmp_name'])) {
        ag_json(['ok' => false, 'error' => 'Arquivo não recebido. Confira o tamanho e tente novamente.'], 422);
    }
    if ((int)$f['size'] <= 0 || (int)$f['size'] > 25 * 1024 * 1024) {
        ag_json(['ok' => false, 'error' => 'Arquivo maior que 25 MB.'], 413);
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) ?: '';
    $types = [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp',
        'image/gif' => 'gif', 'image/avif' => 'avif',
        'video/mp4' => 'mp4', 'video/webm' => 'webm',
    ];
    if (!isset($types[$mime])) ag_json(['ok' => false, 'error' => 'Formato não permitido. Envie imagem JPG, PNG, WebP, GIF, AVIF ou vídeo MP4/WebM.'], 415);
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) ag_json(['ok' => false, 'error' => 'Pasta de uploads indisponível.'], 500);
    $name = date('Ymd-His') . '-' . bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
        ag_json(['ok' => false, 'error' => 'Não foi possível gravar o arquivo no servidor.'], 500);
    }
    @chmod($dir . '/' . $name, 0644);
    $url = 'uploads/' . $name;
    try {
        $db = ag_db();
        $db->exec("CREATE TABLE IF NOT EXISTS ag_media (
          id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
          filename VARCHAR(190) NOT NULL UNIQUE, url VARCHAR(255) NOT NULL,
          mime VARCHAR(100) NOT NULL, size_bytes BIGINT UNSIGNED NOT NULL,
          original_name VARCHAR(255) NULL, uploaded_by INT UNSIGNED NULL,
          created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
          INDEX idx_media_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $db->prepare('INSERT INTO ag_media (filename,url,mime,size_bytes,original_name,uploaded_by) VALUES (?,?,?,?,?,?)')
           ->execute([$name,$url,$mime,(int)$f['size'],mb_substr((string)($f['name'] ?? ''),0,255),(int)$u['id']]);
    } catch (Throwable $e) { /* arquivo já gravado; registro não derruba upload */ }
    ag_audit('Enviou arquivo ' . $name, (int)$u['id']);
    ag_json(['ok' => true, 'url' => $url, 'mime' => $mime, 'size' => (int)$f['size']]);
}

ag_json(['ok' => false, 'error' => 'Ação desconhecida.'], 404);
