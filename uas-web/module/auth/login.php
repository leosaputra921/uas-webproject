<?php
if ($auth->check()) redirect('');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login(trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) redirect('');
    $error = 'Username atau password salah.';
}
require 'template/header.php'; ?>
<div class="flex min-h-screen items-center justify-center p-4 sm:p-6 lg:p-8">
  <section class="grid w-full max-w-5xl overflow-hidden rounded-2xl bg-white shadow-[0_24px_70px_rgba(2,20,45,.35)] lg:min-h-[620px] lg:grid-cols-[1.08fr_.92fr]">
    <aside class="relative hidden overflow-hidden bg-gradient-to-br from-[#063b70] via-[#075985] to-[#087e8b] px-12 py-10 text-white lg:flex lg:flex-col">
      <div class="absolute -right-28 -top-28 h-80 w-80 rounded-full border-[44px] border-white/[.06]"></div>
      <div class="absolute -bottom-32 -left-24 h-72 w-72 rounded-full border-[38px] border-cyan-200/[.08]"></div>
      <div class="absolute right-10 top-36 h-24 w-24 rounded-full bg-cyan-300/[.08] blur-2xl"></div>

      <div class="relative flex items-center gap-4">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl border border-white/25 bg-white/10 shadow-lg backdrop-blur">
          <svg viewBox="0 0 24 24" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path d="M3 9h18l-1.5 11h-15L3 9zM2 9l2-6h16l2 6M9 13v3m6-3v3"/>
          </svg>
        </div>
        <div>
          <p class="text-xs font-bold uppercase tracking-[.2em] text-cyan-100">Selamat datang di</p>
          <p class="text-xl font-bold tracking-wide">Katalog Barang</p>
        </div>
      </div>

      <div class="relative my-auto max-w-md">
        <span class="mb-6 inline-flex items-center gap-2 rounded-full border border-cyan-200/30 bg-cyan-200/10 px-4 py-2 text-xs font-semibold uppercase tracking-[.14em] text-cyan-100">
          <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3z"/><path d="m19 16 .8 2.2L22 19l-2.2.8L19 22l-.8-2.2L16 19l2.2-.8L19 16z"/></svg>
          Belanja jadi lebih mudah
        </span>
        <h1 class="text-4xl font-bold leading-tight tracking-tight">Temukan barang yang pas untuk kebutuhan Anda.</h1>
        <p class="mt-5 max-w-sm text-base leading-7 text-blue-100">
          Jelajahi pilihan barang, cek harga dan stok, lalu tanyakan pemesanan langsung melalui WhatsApp.
        </p>
        <div class="mt-8 flex flex-wrap gap-2 text-xs font-semibold text-white">
          <span class="rounded-lg border border-white/15 bg-white/10 px-3 py-2">Pilihan barang mudah dicari</span>
          <span class="rounded-lg border border-white/15 bg-white/10 px-3 py-2">Pesan langsung via WhatsApp</span>
        </div>
      </div>

      <div class="relative flex items-center gap-3 border-t border-white/15 pt-5 text-sm text-blue-100">
        <svg viewBox="0 0 24 24" class="h-5 w-5 text-cyan-300" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M4 7h16v13H4zM8 7V5a4 4 0 0 1 8 0v2M8 13h8"/>
        </svg>
        <span>Temukan pilihan terbaik Anda hari ini</span>
      </div>
    </aside>

    <div class="flex flex-col justify-center px-6 py-9 sm:px-10 lg:px-12">
      <div class="mb-8 text-center lg:hidden">
        <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-blue-800 to-cyan-700 text-white shadow-lg">
          <svg viewBox="0 0 24 24" class="h-9 w-9" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
            <path d="M3 9h18l-1.5 11h-15L3 9zM2 9l2-6h16l2 6M9 13v3m6-3v3"/>
          </svg>
        </div>
        <p class="mt-3 text-sm font-bold tracking-wide text-blue-950">Katalog Barang</p>
      </div>

      <div class="mb-7">
        <p class="text-sm font-semibold text-blue-700">Satu langkah lagi</p>
        <h2 class="mt-1 text-3xl font-bold text-slate-900">Masuk ke akun</h2>
        <p class="mt-2 text-sm text-slate-500">Masuk untuk melanjutkan dan menjelajahi katalog barang.</p>
      </div>

      <?php if ($error): ?>
      <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <svg viewBox="0 0 24 24" class="mt-.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/>
        </svg>
        <span><?= e($error) ?></span>
      </div>
      <?php endif ?>

      <form method="post" class="space-y-5">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">

        <div>
          <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">Username</label>
          <div class="relative">
            <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <circle cx="12" cy="8" r="4"/><path d="M4 21v-1a8 8 0 0 1 16 0v1"/>
            </svg>
            <input id="username" class="login-focus h-12 w-full rounded-lg border border-slate-300 bg-slate-50 pl-11 pr-4 text-slate-900 transition" name="username" value="<?= e($_POST['username'] ?? '') ?>" autocomplete="username" placeholder="Masukkan username" required autofocus>
          </div>
        </div>

        <div>
          <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
          <div class="relative">
            <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>
            </svg>
            <input id="password" class="login-focus h-12 w-full rounded-lg border border-slate-300 bg-slate-50 pl-11 pr-12 text-slate-900 transition" name="password" type="password" autocomplete="current-password" placeholder="Masukkan password" required>
            <button id="toggle-password" type="button" class="absolute right-3 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded text-slate-500 hover:bg-slate-200 hover:text-slate-800" aria-label="Tampilkan password">
              <svg id="eye-icon" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/><circle cx="12" cy="12" r="3"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-blue-900 px-5 text-sm font-bold text-white shadow-md transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200">
          Masuk
          <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12h14M13 6l6 6-6 6"/>
          </svg>
        </button>
      </form>

      <div class="mt-8 border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
        Katalog Barang &middot; Belanja mudah, pilihan tepat
      </div>
    </div>
  </section>
</div>

<script>
document.getElementById('toggle-password')?.addEventListener('click', function () {
  const password = document.getElementById('password');
  const show = password.type === 'password';
  password.type = show ? 'text' : 'password';
  this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
});
</script>
<?php require 'template/footer.php';
