<?php
$q = trim($_GET['q'] ?? '');
$kategori = $_GET['kategori'] ?? '';
$data = $barang->paginate($q, $kategori, (int)($_GET['page'] ?? 1));
$nomorWhatsapp = NOMOR_WHATSAPP_TOKO;
$gambarProduk = [
    'HP Samsung Android' => 'hp-samsung.svg',
    'HP Xiaomi Android' => 'hp-xiaomi.svg',
    'HP OPPO Android' => 'hp-oppo.svg',
    'Laptop ASUS' => 'laptop-asus.svg',
    'Mouse Wireless' => 'mouse-wireless.svg',
    'Televisi 32 inci' => 'televisi-32.svg',
    'Kipas Angin' => 'kipas-angin.svg',
];
require 'template/header.php'; ?>
<section class="relative mb-7 overflow-hidden rounded-2xl bg-gradient-to-r from-blue-950 via-blue-900 to-cyan-800 px-6 py-8 text-white shadow-lg sm:px-9 sm:py-10">
  <div class="absolute -right-16 -top-28 h-72 w-72 rounded-full border-[36px] border-white/[.06]"></div>
  <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
    <div class="max-w-xl">
      <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-cyan-100">
        <span class="h-2 w-2 rounded-full bg-emerald-300"></span> Katalog Inventaris
      </p>
      <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">Temukan barang yang Anda butuhkan</h1>
      <p class="mt-3 max-w-lg text-sm leading-6 text-blue-100 sm:text-base">
        Lihat pilihan barang, cek ketersediaan, lalu pesan langsung melalui WhatsApp.
      </p>
    </div>
    <?php if ($auth->isAdmin()): ?>
    <a class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-white px-4 py-3 text-sm font-bold text-blue-950 shadow transition hover:bg-blue-50" href="<?= BASE ?>/tambah">
      <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
      Tambah barang
    </a>
    <?php endif ?>
  </div>
</section>

<section class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
  <div class="mb-3 flex items-center justify-between gap-3">
    <div>
      <h2 class="font-bold text-slate-900">Cari barang</h2>
      <p class="mt-1 text-sm text-slate-500">Gunakan nama atau pilih kategori.</p>
    </div>
    <span class="hidden rounded-full bg-blue-50 px-3 py-1 text-sm font-semibold text-blue-900 sm:inline-flex">
      <?= (int)$data['total'] ?> barang ditemukan
    </span>
  </div>
  <form action="<?= BASE ?>/" class="grid gap-3 md:grid-cols-[minmax(0,1fr)_13rem_auto]">
    <label class="relative block">
      <span class="sr-only">Cari nama barang</span>
      <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
      </svg>
      <input class="input h-12 rounded-lg border-slate-300 bg-slate-50 pl-11" name="q" value="<?= e($q) ?>" placeholder="Contoh: laptop, mouse, televisi">
    </label>
    <label>
      <span class="sr-only">Pilih kategori</span>
      <select class="input h-12 rounded-lg border-slate-300 bg-slate-50" name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach (Barang::KATEGORI as $k): ?><option value="<?= e($k) ?>" <?= $k === $kategori ? 'selected' : '' ?>><?= e($k) ?></option><?php endforeach ?>
      </select>
    </label>
    <button class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-blue-900 px-6 font-semibold text-white transition hover:bg-blue-800">
      Cari barang
    </button>
  </form>
  <div class="mt-4 flex flex-wrap gap-2">
    <a class="rounded-full px-3 py-1.5 text-xs font-semibold transition <?= $kategori === '' ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-900' ?>" href="<?= BASE ?>/?<?= e(http_build_query(['q' => $q])) ?>">Semua</a>
    <?php foreach (Barang::KATEGORI as $k): ?>
    <a class="rounded-full px-3 py-1.5 text-xs font-semibold transition <?= $kategori === $k ? 'bg-blue-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-blue-50 hover:text-blue-900' ?>" href="<?= BASE ?>/?<?= e(http_build_query(['q' => $q, 'kategori' => $k])) ?>"><?= e($k) ?></a>
    <?php endforeach ?>
  </div>
</section>

<div class="mb-4 flex items-center justify-between gap-3">
  <div>
    <h2 class="text-xl font-bold text-slate-900">Pilihan barang</h2>
    <p class="mt-1 text-sm text-slate-500">Pilih barang untuk melihat detail dan cara pemesanan.</p>
  </div>
  <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-500 shadow-sm sm:hidden"><?= (int)$data['total'] ?> hasil</span>
</div>

<?php if (!$data['rows']): ?>
<div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
  <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-slate-100 text-slate-400">
    <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
  </div>
  <h3 class="mt-4 font-bold text-slate-900">Barang tidak ditemukan</h3>
  <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain atau tampilkan semua kategori.</p>
  <a class="mt-4 inline-flex rounded-lg bg-blue-900 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800" href="<?= BASE ?>/">Lihat semua barang</a>
</div>
<?php endif ?>
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
<?php foreach ($data['rows'] as $r): ?>
  <?php
    $pesan = 'Halo, saya ingin memesan ' . $r['nama'] . ' (Rp' . number_format($r['harga_jual'], 0, ',', '.') . '). Apakah barang masih tersedia?';
    $tautanPesan = 'https://wa.me/' . $nomorWhatsapp . '?text=' . rawurlencode($pesan);
    $gambar = $r['gambar']
      ? BASE . '/uploads/' . rawurlencode($r['gambar'])
      : BASE . '/assets/products/' . ($gambarProduk[$r['nama']] ?? 'produk-umum.svg');
  ?>
  <article class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-xl">
    <div class="relative h-52 overflow-hidden bg-gradient-to-br from-slate-100 to-blue-100">
      <img class="h-full w-full object-cover transition duration-300 group-hover:scale-105" src="<?= e($gambar) ?>" alt="<?= e($r['nama']) ?>">
      <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-blue-900 shadow-sm"><?= e($r['kategori']) ?></span>
      <?php if ((int)$r['stok'] > 0): ?>
      <span class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-800 shadow-sm">
        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Tersedia
      </span>
      <?php else: ?>
      <span class="absolute right-3 top-3 rounded-full bg-slate-800/90 px-3 py-1 text-xs font-bold text-white">Stok habis</span>
      <?php endif ?>
    </div>
    <div class="flex flex-1 flex-col p-4 sm:p-5">
      <h3 class="text-lg font-bold leading-snug text-slate-900"><?= e($r['nama']) ?></h3>
      <p class="mt-1 text-sm text-slate-500">Stok: <span class="<?= (int)$r['stok'] > 0 ? 'font-semibold text-emerald-700' : 'font-semibold text-red-700' ?>"><?= (int)$r['stok'] ?> unit</span></p>
      <div class="mt-4 border-t border-slate-100 pt-4">
        <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Harga</p>
        <p class="mt-1 text-2xl font-extrabold tracking-tight text-blue-950">Rp<?= number_format($r['harga_jual'], 0, ',', '.') ?></p>
      </div>
      <a class="mt-4 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-bold transition <?= (int)$r['stok'] > 0 ? 'bg-emerald-600 text-white hover:bg-emerald-700 focus:ring-4 focus:ring-emerald-100' : 'pointer-events-none bg-slate-200 text-slate-500' ?>"
         href="<?= (int)$r['stok'] > 0 ? e($tautanPesan) : '#' ?>"
         <?= (int)$r['stok'] > 0 ? 'target="_blank" rel="noopener noreferrer"' : 'aria-disabled="true"' ?>>
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="currentColor" aria-hidden="true">
          <path d="M20.5 3.5A11.8 11.8 0 0 0 12.1 0C5.6 0 .3 5.3.3 11.8c0 2.1.6 4.1 1.6 5.9L0 24l6.5-1.7a11.8 11.8 0 0 0 5.6 1.4h.1c6.5 0 11.8-5.3 11.8-11.8 0-3.2-1.2-6.1-3.5-8.4ZM12.1 21.7a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.9 1 1-3.8-.3-.4a9.8 9.8 0 1 1 8.6 4.8Zm5.4-7.3c-.3-.2-1.8-.9-2.1-1-.3-.1-.5-.2-.7.2-.2.3-.8 1-1 1.2-.2.2-.4.2-.7.1-.3-.2-1.3-.5-2.5-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.5-.6c.2-.2.2-.3.3-.5.1-.2.1-.4 0-.6-.1-.2-.7-1.7-1-2.3-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4-.3.3-1.1 1.1-1.1 2.6s1.1 3 1.2 3.2c.2.2 2.2 3.4 5.4 4.7.8.3 1.4.5 1.9.6.8.2 1.5.2 2.1.1.7-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.2-.3-.3-.6-.4Z"/>
        </svg>
        <?= (int)$r['stok'] > 0 ? 'Pesan via WhatsApp' : 'Stok sedang habis' ?>
      </a>
      <?php if ($auth->isAdmin()): ?>
      <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
        <p class="text-xs text-slate-500">Harga beli: Rp<?= number_format($r['harga_beli'], 0, ',', '.') ?></p>
        <a class="text-sm font-semibold text-blue-700 hover:underline" href="<?= BASE ?>/ubah/<?= $r['id'] ?>">Ubah</a>
        <form method="post" action="<?= BASE ?>/hapus/<?= $r['id'] ?>" onsubmit="return confirm('Hapus barang ini?')">
          <input type="hidden" name="csrf" value="<?= csrf() ?>">
          <button class="text-sm font-semibold text-red-700 hover:underline">Hapus</button>
        </form>
      </div>
      <?php endif ?>
    </div>
  </article>
<?php endforeach ?>
</div>

<nav class="mt-8 flex flex-wrap justify-center gap-2" aria-label="Navigasi halaman">
<?php for ($i = 1; $i <= $data['pages']; $i++): ?>
  <a aria-current="<?= $i === $data['page'] ? 'page' : 'false' ?>" class="grid h-10 min-w-10 place-items-center rounded-lg border px-3 text-sm font-semibold transition <?= $i === $data['page'] ? 'border-blue-900 bg-blue-900 text-white' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-300 hover:text-blue-900' ?>"
     href="<?= BASE ?>/?<?= e(http_build_query(['q' => $q, 'kategori' => $kategori, 'page' => $i])) ?>"><?= $i ?></a>
<?php endfor ?>
</nav>
<?php require 'template/footer.php';
