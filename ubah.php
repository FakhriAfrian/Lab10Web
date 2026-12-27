<?php
$db = new Database();
$id = queryId();
$old = $id ? $db->get('artikel', ['id' => $id]) : null;
if (!$old) {
    setFlash('error', 'Artikel tidak ditemukan.');
    redirect('artikel/index');
}
$old['tag'] = $old['tag'] === '' ? [] : explode(', ', $old['tag']);
require __DIR__ . '/_form.php';
