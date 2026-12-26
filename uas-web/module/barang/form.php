<?php
$id = $page === 'ubah' ? $id : 0;
$item = $id ? $barang->find($id) : ['nama'=>'', 'kategori'=>'', 'harga_beli'=>'', 'harga_jual'=>'', 'stok'=>'', 'gambar'=>''];
if (!$item || ($page === 'ubah' && !$id)) redirect('');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nama', 'kategori', 'harga_beli', 'harga_jual', 'stok'] as $f) $item[$f] = trim($_POST[$f] ?? '');

    if ($item['nama'] === '' || !in_array($item['kategori'], Barang::KATEGORI, true)) $error = 'Nama dan kategori wajib diisi.';
    foreach (['harga_beli', 'harga_jual', 'stok'] as $f) {
        if (!ctype_digit($item[$f])) $error = 'Harga dan stok harus berupa angka 0 atau lebih.';
    }

    $file = $_FILES['gambar'] ?? null;
    if (!$error && $file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = $file['error'] === UPLOAD_ERR_OK ? mime_content_type($file['tmp_name']) : '';
        if (!isset($types[$mime]) || $file['size'] > 2000000) {
            $error = 'Gambar harus JPG, PNG, atau WEBP, maksimal 2 MB.';
        } else {
            $name = bin2hex(random_bytes(8)) . '.' . $types[$mime];
            if (move_uploaded_file($file['tmp_name'], "uploads/$name")) $item['gambar'] = $name;
            else $error = 'Gambar gagal disimpan.';
        }
    }
    if (!$error) { $barang->save($item, $id); redirect(''); }
}
require 'template/header.php'; ?>
<form method="post" enctype="multipart/form-data" class="mx-auto max-w-lg space-y-3 rounded-lg bg-white p-6">
  <h1 class="text-2xl font-bold"><?= $id ? 'Ubah' : 'Tambah' ?> barang</h1>
  <?php if ($error): ?><p class="rounded bg-red-100 p-2 text-red-800"><?= $error ?></p><?php endif ?>
  <input type="hidden" name="csrf" value="<?= csrf() ?>">
  <label class="block">Nama barang<input class="input" name="nama" maxlength="100" value="<?= e($item['nama']) ?>" required></label>
  <label class="block">Kategori<select class="input" name="kategori">
    <?php foreach (Barang::KATEGORI as $k): ?><option <?= $k === $item['kategori'] ? 'selected' : '' ?>><?= $k ?></option><?php endforeach ?>
  </select></label>
  <?php foreach (['harga_beli' => 'Harga beli', 'harga_jual' => 'Harga jual', 'stok' => 'Stok'] as $f => $label): ?>
  <label class="block"><?= $label ?><input class="input" type="number" min="0" name="<?= $f ?>" value="<?= e($item[$f]) ?>" required></label>
  <?php endforeach ?>
  <label class="block">Gambar (opsional)<input class="input" type="file" name="gambar" accept="image/*"></label>
  <button class="btn">Simpan</button>
  <a class="ml-3 underline" href="<?= BASE ?>/">Batal</a>
</form>
<?php require 'template/footer.php';
