<?php
date_default_timezone_set('Asia/Jakarta');
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'gudang_pegawai_app');
define('APP_NAME', 'SIMGP');



$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script   = str_replace('\\','/',$_SERVER['SCRIPT_NAME']);
$base     = '';
if (preg_match('/^(.*\/gudang_pegawai_app)\//', $script, $m)) {
    $base = $m[1];
}
define('BASE_URL', $protocol . '://' . $host . $base . '/');


try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:30px;background:#fef2f2;color:#b91c1c;border-radius:8px;margin:20px">
        <h2>❌ Koneksi Database Gagal</h2>
        <p>Pastikan MySQL sudah berjalan dan database <strong>'.DB_NAME.'</strong> sudah dibuat.</p>
        <p>Error: '.$e->getMessage().'</p>
    </div>');
}


function catatPengunjung($pdo, $halaman = '') {
    try {
        $ip  = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $tgl = date('Y-m-d');

        $cek = $pdo->prepare("SELECT id FROM pengunjung WHERE ip_address=? AND tanggal=? LIMIT 1");
        $cek->execute([$ip, $tgl]);

        if (!$cek->fetch()) {
            $pdo->prepare("INSERT INTO pengunjung (ip_address, halaman, tanggal) VALUES (?, ?, ?)")
                ->execute([$ip, $halaman, $tgl]);
        }
    } catch(Exception $e) {}
}


function logAktivitas($pdo, $user_id, $aksi, $detail = '') {
    try {
        $ip     = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $waktu  = date('Y-m-d H:i:s'); // WIB karena timezone sudah di-set Asia/Jakarta
        $pdo->prepare("INSERT INTO log_aktivitas (user_id,aksi,detail,ip_address,created_at) VALUES (?,?,?,?,?)")
            ->execute([$user_id, $aksi, $detail, $ip, $waktu]);
    } catch(Exception $e) {}
}
