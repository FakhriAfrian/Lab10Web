<?php
// Dipakai bersama oleh tambah.php dan ubah.php. Butuh: $db, $id (0 = tambah), $old.
$kategori = array_column($db->select("SELECT id, nama FROM kategori ORDER BY nama"), 'nama', 'id');
$status = ['draft' => 'Draft', 'terbit' => 'Terbit'];
$tags = ['PHP' => 'PHP', 'OOP' => 'OOP', 'Database' => 'Database', 'Web' => 'Web'];
$errors = [];
if (isPost()) {
    foreach (['judul', 'kategori_id', 'status', 'isi'] as $f) {
        $old[$f] = input($f);
    }
    $pilih = is_array($_POST['tag'] ?? null) ? $_POST['tag'] : [];
    $old['tag'] = array_values(array_intersect(array_keys($tags), $pilih));

    if (!csrfValid()) $errors['judul'] = 'Sesi formulir kedaluwarsa, kirim ulang.';
    elseif ($old['judul'] === '' || mb_strlen($old['judul']) > 150) $errors['judul'] = 'Judul wajib diisi (maks. 150).';
    if (!isset($kategori[$old['kategori_id']])) $errors['kategori_id'] = 'Pilih kategori.';
    if (!isset($status[$old['status']])) $errors['status'] = 'Pilih status.';
    if ($old['isi'] === '') $errors['isi'] = 'Isi artikel wajib diisi.';

    if (!$errors) {
        $data = [
            'judul' => $old['judul'], 'kategori_id' => $old['kategori_id'], 'status' => $old['status'],
            'tag' => implode(', ', $old['tag']), 'isi' => $old['isi'],
        ];
        $id ? $db->update('artikel', $data, ['id' => $id]) : $db->insert('artikel', $data);
        setFlash('sukses', 'Artikel berhasil ' . ($id ? 'diperbarui.' : 'ditambahkan.'));
        redirect('artikel/index');
    }
}
$form = new Form(url($id ? 'artikel/ubah' : 'artikel/tambah', $id ? ['id' => $id] : []), "Simpan");
$form->addHidden('csrf', csrfToken());
// Tanpa atribut required agar validasi sisi server dapat diamati.
$form->addField('judul', 'Judul');
$form->addField('kategori_id', 'Kategori', 'select', ['' => '- pilih -'] + $kategori);
$form->addField('status', 'Status', 'radio', $status, ['default' => 'draft']);
$form->addField('tag', 'Tag', 'checkbox', $tags);
$form->addField('isi', 'Isi', 'textarea');
$form->setValues($old);
$form->setErrors($errors);
?>
<h1 class="judul-halaman"><?= e($title) ?></h1>
<section class="kartu"><?php $form->displayForm(); ?></section>
