<?php
$db = new Database();
$id = queryId();
$old = $id ? $db->get('buku', ['id' => $id]) : null;
if (!$old) {
    setFlash('error', 'Data buku tidak ditemukan.');
    redirect('buku/index');
}
require __DIR__ . '/_form.php';
