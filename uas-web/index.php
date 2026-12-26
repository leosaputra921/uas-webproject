<?php
// Front controller: semua request masuk lewat sini (lihat .htaccess)
session_start();
require 'config.php';
spl_autoload_register(fn($c) => require __DIR__ . "/class/$c.php");

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function redirect($path) { header('Location: ' . BASE . "/$path"); exit; }
function csrf() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf(), $_POST['csrf'] ?? '')) {
    http_response_code(419);
    exit('Sesi formulir tidak valid. Muat ulang halaman.');
}

$db = new Database();
$auth = new Auth($db);
$barang = new Barang($db);

[$page, $id] = array_pad(explode('/', trim($_GET['url'] ?? '', '/')), 2, null);
$id = (int)$id;

$routes = [ // url => [file, role yang boleh akses]
    ''       => ['barang/index', ['admin', 'user']],
    'login'  => ['auth/login',   null],
    'logout' => ['auth/logout',  null],
    'tambah' => ['barang/form',  ['admin']],
    'ubah'   => ['barang/form',  ['admin']],
    'hapus'  => ['barang/hapus', ['admin']],
];

if (!isset($routes[$page])) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
[$file, $roles] = $routes[$page];
if ($roles) {
    if (!$auth->check()) redirect('login');
    if (!in_array($auth->role(), $roles, true)) { http_response_code(403); exit('Akses ditolak.'); }
}
require "module/$file.php";
