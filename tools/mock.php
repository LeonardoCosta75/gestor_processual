<?php
// Servidor de teste (sem Laravel) com as mesmas rotas do sistema.
$u = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); $m = $_SERVER['REQUEST_METHOD'];
$dir = '/tmp/mock';
if ($u === '/' && $m === 'GET') {
    $h = file_get_contents('/home/claude/port/prototipo.html');
    $e = is_file("$dir/estado.json") ? file_get_contents("$dir/estado.json") : 'null';
    $e = str_replace(['</', '<!--'], ['<\/', '<\!--'], $e);
    header('Content-Type: text/html; charset=utf-8');
    echo str_replace(['@@CSRF@@', '/*@ESTADO*/null'], ['tok', $e], $h); return;
}
if ($u === '/api/estado' && $m === 'PUT') { file_put_contents("$dir/estado.json", file_get_contents('php://input')); echo '{"ok":true}'; return; }
if ($u === '/api/anexos' && $m === 'POST') {
    $id = count(glob("$dir/f/*")) + 1; $f = $_FILES['arquivo'];
    move_uploaded_file($f['tmp_name'], "$dir/f/$id"); file_put_contents("$dir/f/$id.mime", $f['type']);
    header('Content-Type: application/json'); echo json_encode(['id' => $id, 'mime' => $f['type'], 'tamanho' => $f['size']]); return;
}
if (preg_match('#^/api/anexos/(\d+)$#', $u, $r)) { header('Content-Type: ' . file_get_contents("$dir/f/{$r[1]}.mime")); readfile("$dir/f/{$r[1]}"); return; }
http_response_code(404);
