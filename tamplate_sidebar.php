<?php
$menu = [
    "Umum"     => ["home/index" => "Home", "home/profil" => "Profil"],
    "Buku"     => ["buku/index" => "Data Buku", "buku/tambah" => "Tambah Buku"],
    "Artikel"  => ["artikel/index" => "Daftar Artikel", "artikel/tambah" => "Tambah Artikel"],
    "Kategori" => ["kategori/index" => "Daftar Kategori", "kategori/tambah" => "Tambah Kategori"],
];
?>
<nav class="sidebar">
  <?php foreach ($menu as $grup => $items): ?>
    <h3><?= e($grup) ?></h3>
    <?php foreach ($items as $route => $label): ?>
      <a href="<?= e(url($route)) ?>"<?= $route === $routeKey ? ' class="aktif"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  <?php endforeach; ?>
</nav>
