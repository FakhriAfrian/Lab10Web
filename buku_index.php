<?php
$db = new Database();
$q  = is_string($_GET['q'] ?? '') ? trim($_GET['q'] ?? '') : '';
$like = '%' . $q . '%';
$rows = $db->select("SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? ORDER BY id", [$like, $like]);
?>
<h1 class="judul-halaman">Data Buku</h1>
<form class="cari-box" method="get" action="<?= e(url('buku/index')) ?>">
  <input type="text" name="q" value="<?= e($q) ?>" placeholder="Cari judul atau penulis">
  <button class="btn">Cari</button>
  <a class="btn btn-emas" href="<?= e(url('buku/tambah')) ?>">Tambah Buku</a>
</form>
<section class="kartu tabel-wrap"><table>
  <thead><tr><th>Sampul</th><th>Judul</th><th>Kategori</th><th>Harga</th><th>Stok</th><?php if (isLoggedIn()): ?><th>Aksi</th><?php endif; ?></tr></thead>
  <tbody>
  <?php foreach ($rows as $b): ?>
    <tr>
      <td><img class="cover" src="<?= e(asset('img/covers/' . $b['cover'])) ?>" alt=""></td>
      <td><strong><?= e($b['judul']) ?></strong><br><small><?= e($b['penulis']) ?></small></td>
      <td><?= e($b['kategori']) ?></td><td><?= e(formatRupiah($b['harga'])) ?></td><td><?= (int) $b['stok'] ?></td>
      <?php if (isLoggedIn()): ?><td><?= tombolAksi('buku', (int) $b['id']) ?></td><?php endif; ?>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="6" class="kosong">Data tidak ditemukan.</td></tr><?php endif; ?>
  </tbody>
</table></section>
