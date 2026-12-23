<?php 
date_default_timezone_set('Asia/Jakarta');
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); cekRole(['superadmin','admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barang_id  = (int)$_POST['barang_id'];
    $jenis      = $_POST['jenis'];
    $jumlah     = (int)$_POST['jumlah'];
    $keterangan = trim($_POST['keterangan'] ?? '');
    if ($jenis === 'keluar') {
        $stmt = $pdo->prepare("SELECT stok, nama_barang FROM barang WHERE id=?");
        $stmt->execute([$barang_id]);
        $barang = $stmt->fetch();
        if ($barang['stok'] < $jumlah) {
            header('Location: index.php?error=Stok+tidak+cukup!+Stok+tersedia: ' . $barang['stok']);
            exit;
        }
    }
    $kode = 'TRX-' . date('Ymd') . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT);
    $pdo->beginTransaction();
    try {
        $waktu_sekarang = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("INSERT INTO transaksi (kode_transaksi,barang_id,jenis,jumlah,keterangan,user_id,created_at) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$kode, $barang_id, $jenis, $jumlah, $keterangan, $_SESSION['user_id'], $waktu_sekarang]);
        $op = $jenis === 'masuk' ? '+' : '-';
        $pdo->prepare("UPDATE barang SET stok=stok{$op}? WHERE id=?")->execute([$jumlah, $barang_id]);
        logAktivitas($pdo, $_SESSION['user_id'], 'Transaksi ' . ucfirst($jenis), "Kode: $kode, Jumlah: $jumlah");
        $pdo->commit();
        header('Location: index.php?success=Transaksi+berhasil+disimpan');
    } catch (Exception $e) {
        $pdo->rollBack();
        header('Location: index.php?error=Transaksi+gagal:+' . urlencode($e->getMessage()));
    }
}
exit;