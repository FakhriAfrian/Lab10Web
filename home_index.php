<?php
$db = new Database();
$r = $db->first("SELECT (SELECT COUNT(*) FROM buku) buku, (SELECT COUNT(*) FROM artikel) artikel, (SELECT COUNT(*) FROM kategori) kategori");
?>
<section class="hero">
  <div><h1>Selamat datang di <?= e(APP_NAME) ?></h1>
  <p>Aplikasi modular PHP OOP: class Form, class Database, template, dan routing.</p></div>
  <a class="btn btn-emas" href="<?= e(url('buku/index')) ?>">Lihat Data Buku</a>
</section>
<section class="stat-grid">
  <div class="stat"><b><?= (int) $r['buku'] ?></b><small>Judul buku</small></div>
  <div class="stat"><b><?= (int) $r['artikel'] ?></b><small>Artikel</small></div>
  <div class="stat"><b><?= (int) $r['kategori'] ?></b><small>Kategori</small></div>
</section>
