<?php
if (isLoggedIn()) redirect('home/index');
$errors = [];
if (isPost()) {
    $user = csrfValid() ? (new Database())->get('users', ['email' => input('email')]) : null;
    if ($user && $user['password'] && password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'nama' => $user['nama']];
        setFlash('sukses', 'Selamat datang, ' . $user['nama'] . '.');
        redirect('home/index');
    }
    $errors['password'] = 'Email atau password salah.';
}
$form = new Form(url('auth/login'), "Masuk");
$form->addHidden('csrf', csrfToken());
$form->addField('email', 'Email', 'email', [], ['required' => true]);
$form->addField('password', 'Password', 'password', [], ['required' => true]);
$form->setValues(['email' => input('email')]);
$form->setErrors($errors);
?>
<h1 class="judul-halaman">Masuk</h1>
<section class="kartu"><?php $form->displayForm(); ?>
<p class="catatan">Akun demo: <b>siti@gmail.com</b> / <b>siti123</b></p></section>
