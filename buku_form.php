<?php
// Dipakai bersama oleh tambah.php dan ubah.php. Butuh: $db, $id (0 = tambah), $old.
$kategori = ['Buku Ajar', 'Modul', 'Referensi'];
$covers = [
    'cover-default.png' => 'Sampul standar', 'pengantar_komunikasi.jpg' => 'Pengantar Komunikasi',
    'manajemen_keuangan.jpg' => 'Manajemen Keuangan', 'kepemimpinan.jpg' => 'Kepemimpinan',
    'mikrobiologi.jpg' => 'Mikrobiologi', 'paud_perkembangan.jpg' => 'Perkembangan Anak',
];
$errors = [];
if (isPost()) {
    foreach (['judul', 'penulis', 'kategori', 'harga', 'stok', 'cover', 'deskripsi'] as $f) {
        $old[$f] = input($f);
    }
    if (!csrfValid()) $errors['judul'] = 'Sesi formulir kedaluwarsa, kirim ulang.';
    elseif (mb_strlen($old['judul']) < 3 || mb_strlen($old['judul']) > 150) $errors['judul'] = 'Judul harus 3-150 karakter.';
    if (mb_strlen($old['penulis']) < 3 || mb_strlen($old['penulis']) > 100) $errors['penulis'] = 'Penulis harus 3-100 karakter.';
    if (!in_array($old['kategori'], $kategori, true)) $errors['kategori'] = 'Pilih kategori.';
    foreach (['harga' => 99999999, 'stok' => 100000] as $f => $max) {
        if (filter_var($old[$f], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => $max]]) === false) {
            $errors[$f] = ucfirst($f) . " harus angka bulat 0-$max.";
        }
    }
    if (!isset($covers[$old['cover']])) $errors['cover'] = 'Pilih sampul.';
    if (mb_strlen($old['deskripsi']) > 500) $errors['deskripsi'] = 'Maksimal 500 karakter.';

    if (!$errors) {
        $data = array_intersect_key($old, array_flip(['judul', 'penulis', 'kategori', 'harga', 'stok', 'cover', 'deskripsi']));
        $id ? $db->update('buku', $data, ['id' => $id]) : $db->insert('buku', $data);
        setFlash('sukses', 'Data buku berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
        redirect('buku/index');
    }
}

$form = new Form(url($id ? 'buku/ubah' : 'buku/tambah', $id ? ['id' => $id] : []), $id ? "Simpan Perubahan" : "Simpan");
$form->addHidden('csrf', csrfToken());
$form->addField('judul', 'Judul', 'text', [], ['required' => true]);
$form->addField('penulis', 'Penulis', 'text', [], ['required' => true]);
$form->addField('kategori', 'Kategori', 'select', array_combine($kategori, $kategori));
$form->addField('harga', 'Harga (Rp)', 'number', [], ['required' => true]);
$form->addField('stok', 'Stok', 'number', [], ['required' => true]);
$form->addField('cover', 'Sampul', 'select', $covers);
$form->addField('deskripsi', 'Deskripsi', 'textarea');
$form->setValues($old);
$form->setErrors($errors);
?>
<h1 class="judul-halaman"><?= e($title) ?></h1>
<section class="kartu"><?php $form->displayForm(); ?></section>
