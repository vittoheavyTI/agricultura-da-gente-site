<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

if (!ag_config()) { header('Location: install.php'); exit; }

$html = file_get_contents(__DIR__ . '/site.html');
if ($html === false) { http_response_code(500); exit('site.html não encontrado.'); }

$user = ag_user();
$inject = '<script>window.__AG_SERVER__=true;'
    . 'window.__AG_DB__=' . json_encode(ag_content(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) . ';'
    . 'window.__AG_USER__=' . json_encode($user ? [
        'id' => (string)$user['id'], 'name' => $user['name'],
        'email' => $user['email'], 'role' => $user['role'], 'active' => true,
      ] : null, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) . ';'
    . 'window.__AG_CSRF__=' . json_encode(ag_csrf()) . ';</script>';

$html = str_replace('</head>', $inject . '</head>', $html);
// Revalidação barata: se nada mudou (mesma sessão), responde 304 sem corpo.
$etag = '"' . hash('sha256', $html . '|' . session_id()) . '"';
header('ETag: ' . $etag);
header('Cache-Control: no-cache, must-revalidate');
if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) { http_response_code(304); exit; }
header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
echo $html;
