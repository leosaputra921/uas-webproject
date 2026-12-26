<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= isset($page) && $page === 'login' ? 'Masuk - Katalog Barang' : 'Data Barang' ?></title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<style type="text/tailwindcss">
.input { @apply w-full rounded border border-slate-300 bg-white px-3 py-2; }
.btn { @apply inline-block rounded bg-blue-900 px-4 py-2 text-center font-semibold text-white hover:bg-blue-800; }

.login-page {
  background:
    radial-gradient(circle at 15% 15%, rgba(255,255,255,.12), transparent 28rem),
    linear-gradient(135deg, #08284f 0%, #0b4a83 58%, #087e8b 100%);
}
.login-grid {
  background-image:
    linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
  background-size: 32px 32px;
}
.login-focus:focus {
  outline: none;
  border-color: #1d4ed8;
  box-shadow: 0 0 0 4px rgba(37,99,235,.12);
}
</style>
</head>
<body class="<?= isset($page) && $page === 'login' ? 'login-page login-grid min-h-screen text-slate-900' : 'min-h-screen bg-slate-100 text-slate-900' ?>">
<?php if ($auth->check()): ?>
<header class="bg-blue-900 text-white">
  <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2 p-4">
    <a href="<?= BASE ?>/" class="text-xl font-bold">Data Barang</a>
    <div class="flex items-center gap-3 text-sm">
      <span><?= e($_SESSION['user']['username']) ?> (<?= e($auth->role()) ?>)</span>
      <form method="post" action="<?= BASE ?>/logout">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <button class="rounded border border-white px-3 py-1">Keluar</button>
      </form>
    </div>
  </nav>
</header>
<?php endif ?>
<main class="<?= isset($page) && $page === 'login' ? '' : 'mx-auto max-w-5xl p-4' ?>">
