<?php
// Latihan 3 dan bagian 6 - integrasi class Form dan Database
require_once __DIR__ . '/../class/Form.php';
require_once __DIR__ . '/../class/Database.php';

$pesan = "";
$users = [];
try {
    $db = new Database();
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus"])) {
            // Baris dengan password adalah akun login: tidak boleh dihapus dari halaman latihan.
            $u = $db->get('users', ['id' => (int) $_POST["hapus"]]);
            $pesan = ($u && $u['password'] === null && $db->deleteUser($u['id']))
                ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
            }
        }
    }
    $users = $db->getAllUsers();
} catch (RuntimeException $e) {
    error_log($e->getMessage());
    $pesan = "Terjadi kesalahan database.";
}
$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Pengguna</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><main class="container">
<h2>Form Input User (OOP)</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<section class="kartu"><?php $form->displayForm(); ?></section>
<section class="kartu"><table>
  <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
  <?php foreach ($users as $u): ?>
  <tr><td><?= (int) $u['id'] ?></td><td><?= htmlspecialchars($u['nama']) ?></td><td><?= htmlspecialchars($u['email']) ?></td>
    <td><form method="post"><button class="btn btn-kecil btn-bahaya" name="hapus" value="<?= (int) $u['id'] ?>">Hapus</button></form></td></tr>
  <?php endforeach; ?>
</table></section>
</main></body>
</html>
