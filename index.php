<?php
$db = new Database();
$rows = $db->select("SELECT a.*, k.nama AS kategori FROM artikel a JOIN kategori k ON k.id = a.kategori_id ORDER BY a.id DESC");
?>
<h1 class="judul-halaman">Daftar Artikel</h1>
<p><a class="btn btn-emas" href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a></p><br>
<section class="kartu tabel-wrap"><table>
  <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><?php if (isLoggedIn()): ?><th>Aksi</th><?php endif; ?></tr></thead>
  <tbody>
  <?php foreach ($rows as $a): ?>
    <tr>
      <td><strong><?= e($a['judul']) ?></strong><br><small><?= e(mb_strimwidth($a['isi'], 0, 70, '...')) ?></small></td>
      <td><?= e($a['kategori']) ?></td><td><?= e(ucfirst($a['status'])) ?></td><td><?= e($a['tag']) ?></td>
      <?php if (isLoggedIn()): ?><td><?= tombolAksi('artikel', (int) $a['id']) ?></td><?php endif; ?>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="5" class="kosong">Belum ada artikel.</td></tr><?php endif; ?>
  </tbody>
</table></section>
