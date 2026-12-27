<?php
if (isPost() && csrfValid()) {
    unset($_SESSION['user']);
    session_regenerate_id(true);
    setFlash('sukses', 'Anda telah keluar.');
}
redirect('home/index');
