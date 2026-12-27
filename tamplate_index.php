<?php
/**
 * index.php - front controller dan router.
 * Fakhri Afrian - 312410074 - Universitas Pelita Bangsa
 */
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/helpers/functions.php";
session_start();

define('APP_NAME', 'Toko Buku Kampus');
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

$path     = $_SERVER["PATH_INFO"] ?? "/home/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), 'strlen'));
$module   = $segments[0] ?? "home";
$page     = $segments[1] ?? "index";

// Whitelist route: [judul halaman, wajib login]
$routes = [
    "home/index"      => ["Home", false],
    "home/profil"     => ["Profil", false],
    "buku/index"      => ["Data Buku", false],
    "buku/tambah"     => ["Tambah Buku", true],
    "buku/ubah"       => ["Ubah Buku", true],
    "buku/hapus"      => ["Hapus Buku", true],
    "artikel/index"   => ["Daftar Artikel", false],
    "artikel/tambah"  => ["Tambah Artikel", true],
    "artikel/ubah"    => ["Ubah Artikel", true],
    "artikel/hapus"   => ["Hapus Artikel", true],
    "kategori/index"  => ["Daftar Kategori", false],
    "kategori/tambah" => ["Tambah Kategori", true],
    "kategori/ubah"   => ["Ubah Kategori", true],
    "kategori/hapus"  => ["Hapus Kategori", true],
    "auth/login"      => ["Masuk", false],
    "auth/logout"     => ["Keluar", false],
];
$routeKey = $module . "/" . $page;
$found    = isset($routes[$routeKey]) && count($segments) <= 2;
[$title, $needLogin] = $found ? $routes[$routeKey] : ["404", false];

if ($needLogin && !isLoggedIn()) {
    setFlash('error', 'Silakan masuk terlebih dahulu.');
    redirect('auth/login');
}

// Modul ditampung di buffer agar redirect masih bisa dilakukan sebelum HTML terkirim.
ob_start();
try {
    if ($found) {
        // Path dibentuk hanya dari kunci yang sudah lolos whitelist.
        require __DIR__ . "/module/" . $routeKey . ".php";
    } else {
        http_response_code(404);
        echo "<section class=\"kartu\"><h2>404 - Modul atau halaman tidak ditemukan</h2></section>";
    }
    $content = ob_get_clean();
} catch (RuntimeException $e) {
    ob_end_clean();
    error_log($e->getMessage());
    http_response_code(500);
    $content = "<section class=\"kartu\"><h2>Terjadi kesalahan database.</h2><p>Periksa MySQL dan config.php.</p></section>";
}

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
