<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin();
$stmt = $pdo->prepare("SELECT * FROM barang WHERE id=?");
$stmt->execute([$_GET['id']??0]);
$barang = $stmt->fetch();
if (!$barang) die('Barang tidak ditemukan');
$page_title = 'Barcode: ' . $barang['nama_barang'];
$active_menu = 'barang';
require_once '../../includes/header.php';
?>
<div class="card" style="max-width:400px;margin:0 auto;text-align:center">
  <div class="card-header">
    <div class="card-title">🔢 Barcode Barang</div>
    <a href="index.php" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div class="card-body">
    <div style="margin-bottom:16px">
      <div style="font-weight:700;font-size:1.1rem"><?= htmlspecialchars($barang['nama_barang']) ?></div>
      <div style="color:var(--text-muted);font-size:.85rem"><?= htmlspecialchars($barang['kode_barang']) ?></div>
    </div>
    
    <svg id="barcode"></svg>
    <div style="margin-top:16px">
      <button onclick="window.print()" class="btn btn-accent">🖨️ Cetak Barcode</button>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script>
JsBarcode("#barcode", "<?= addslashes($barang['kode_barang']) ?>", {
  format: "CODE128",
  width: 2, height: 80,
  displayValue: true,
  fontSize: 16,
  margin: 20
});
</script>
<style>@media print { .app-header, #sidebar, .btn { display: none !important; } .main-content { margin: 0; } }</style>
<?php require_once '../../includes/footer.php'; ?>