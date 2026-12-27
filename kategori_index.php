<?php
$db = new Database();
$rows = $db->select("SELECT * FROM kategori ORDER BY id");
?>
<h1 class="judul-halaman">Daftar Kategori</h1>
<p><a class="btn btn-emas" href="<?= e(url('kategori/tambah')) ?>">Tambah Kategori</a></p><br>
<section class="kartu tabel-wrap"><table>
  <thead><tr><th>ID</th><th>Nama</th><th>Keterangan</th><?php if (isLoggedIn()): ?><th>Aksi</th><?php endif; ?></tr></thead>
  <tbody>
  <?php foreach ($rows as $k): ?>
    <tr><td><?= (int) $k['id'] ?></td><td><?= e($k['nama']) ?></td><td><?= e($k['keterangan']) ?></td>
    <?php if (isLoggedIn()): ?><td><?= tombolAksi('kategori', (int) $k['id']) ?></td><?php endif; ?></tr>
  <?php endforeach; ?>
  </tbody>
</table></section>
