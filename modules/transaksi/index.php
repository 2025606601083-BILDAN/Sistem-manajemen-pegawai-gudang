<?php
date_default_timezone_set('Asia/Jakarta');
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin();
$page_title  = 'Transaksi Barang';
$breadcrumb  = 'Gudang / Transaksi';
$active_menu = 'transaksi';
date_default_timezone_set('Asia/Jakarta');
$tgl_dari = $_GET['dari'] ?? date('Y-m-01');
$tgl_ke   = $_GET['ke']   ?? date('Y-m-d');
$jenis    = $_GET['jenis'] ?? '';
$sql = "SELECT t.*, b.nama_barang, b.kode_barang, u.nama_lengkap
        FROM transaksi t JOIN barang b ON t.barang_id=b.id JOIN users u ON t.user_id=u.id
        WHERE DATE(t.created_at) BETWEEN ? AND ?";
$params = [$tgl_dari, $tgl_ke];
if ($jenis) { $sql .= " AND t.jenis=?"; $params[] = $jenis; }
$sql .= " ORDER BY t.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transaksis = $stmt->fetchAll();
$barangs = $pdo->query("SELECT id, kode_barang, nama_barang, stok FROM barang ORDER BY nama_barang")->fetchAll();
require_once '../../includes/header.php';
?>
<div style="display:flex;gap:20px;margin-bottom:20px;flex-wrap:wrap">
  <?php if(isAdmin()): ?>
  <div class="card" style="flex:1;min-width:300px">
    <div class="card-header"><div class="card-title">➕ Input Transaksi</div></div>
    <div class="card-body">
      <form method="POST" action="proses.php">
        <div class="form-group">
          <label class="form-label">Pilih Barang *</label>
          <select name="barang_id" id="selectBarang" class="form-control" required>
            <option value="">— Pilih Barang —</option>
            <?php foreach($barangs as $b): ?>
            <option value="<?= $b['id'] ?>" data-kode="<?= htmlspecialchars($b['kode_barang']) ?>">
              <?= htmlspecialchars($b['kode_barang'] . ' - ' . $b['nama_barang']) ?> (Stok: <?= $b['stok'] ?>)
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Jenis Transaksi *</label>
          <select name="jenis" class="form-control" required>
            <option value="masuk">↑ Barang Masuk</option>
            <option value="keluar">↓ Barang Keluar</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Jumlah *</label>
          <input type="number" name="jumlah" class="form-control" min="1" required placeholder="Jumlah">
        </div>
        <div class="form-group">
          <label class="form-label">Keterangan</label>
          <textarea name="keterangan" class="form-control" rows="2" placeholder="Keterangan transaksi..."></textarea>
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%">💾 Simpan Transaksi</button>
      </form>
      <hr style="margin:20px 0;border-color:var(--border)">
      <button class="btn btn-teal btn-sm" style="width:100%" onclick="bukaModalScan()">📷 Scan Barcode Barang</button>
      <div id="scan-info" style="margin-top:8px;font-size:.8rem;color:var(--text-muted);text-align:center">
        Scan kode barang otomatis memilih di dropdown
      </div>
    </div>
  </div>
  <?php endif; ?>
  <div class="card" style="flex:2;min-width:300px">
    <div class="card-header"><div class="card-title">📋 Histori Transaksi</div></div>
    <div class="card-body">
      <form method="GET" style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap">
        <input type="date" name="dari" class="form-control" value="<?= $tgl_dari ?>" style="width:150px">
        <input type="date" name="ke"   class="form-control" value="<?= $tgl_ke ?>"   style="width:150px">
        <select name="jenis" class="form-control" style="width:140px">
          <option value="">Semua Jenis</option>
          <option value="masuk"  <?= $jenis==='masuk'?'selected':'' ?>>↑ Masuk</option>
          <option value="keluar" <?= $jenis==='keluar'?'selected':'' ?>>↓ Keluar</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      </form>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Kode</th><th>Barang</th><th>Jenis</th><th>Jml</th><th>Oleh</th><th>Tanggal</th></tr></thead>
          <tbody>
            <?php foreach($transaksis as $t): ?>
            <tr>
              <td><code style="font-size:.75rem"><?= $t['kode_transaksi'] ?></code></td>
              <td><?= htmlspecialchars($t['nama_barang']) ?></td>
              <td><?= $t['jenis']==='masuk'
                  ? '<span class="badge badge-success">↑ Masuk</span>'
                  : '<span class="badge badge-danger">↓ Keluar</span>' ?></td>
              <td><?= number_format($t['jumlah']) ?></td>
              <td><?= htmlspecialchars($t['nama_lengkap']) ?></td>
              <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($transaksis)): ?>
            <tr><td colspan="6" style="text-align:center;padding:24px;color:var(--text-muted)">Tidak ada transaksi pada periode ini</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<div class="modal-overlay" id="modalScan" style="display:none;align-items:center;justify-content:center">
  <div class="modal-box" style="max-width:460px;width:95%">
    <div class="modal-header">
      <div class="modal-title">📷 Scan Barcode Barang</div>
      <button class="modal-close" onclick="tutupModalScan()">×</button>
    </div>
    <div class="modal-body">
      <p style="font-size:.83rem;color:var(--text-muted);margin-bottom:12px">
        Arahkan kamera ke barcode atau QR code barang. Izinkan akses kamera jika diminta browser.
      </p>
      <div id="reader" style="width:100%;border-radius:8px;overflow:hidden;background:#111;min-height:220px;position:relative"></div>
      <div id="scan-status" style="margin-top:10px;padding:10px 14px;background:var(--bg);border-radius:6px;font-size:.83rem;color:var(--text-muted)">
        ⏳ Memulai kamera...
      </div>
      <div id="scan-result-box" style="display:none;margin-top:10px;padding:12px 14px;background:rgba(34,197,94,.1);border:1px solid #22c55e;border-radius:6px">
        <div style="color:#22c55e;font-weight:700;font-size:.85rem">✅ Barcode terdeteksi:</div>
        <div id="scan-result-text" style="font-family:monospace;font-size:.95rem;margin-top:4px"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="tutupModalScan()">Tutup Kamera</button>
    </div>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
var qrScanner = null;
var sedangScan = false;
function bukaModalScan() {
  var modal = document.getElementById('modalScan');
  modal.style.display = 'flex';
  document.getElementById('scan-result-box').style.display = 'none';
  document.getElementById('scan-status').textContent = '⏳ Memulai kamera...';
  document.getElementById('reader').innerHTML = '';
  setTimeout(mulaiScan, 400);
}
function mulaiScan() {
  if (sedangScan) return;
  qrScanner = new Html5Qrcode('reader');
  qrScanner.start(
    { facingMode: 'environment' },
    { fps: 10, qrbox: { width: 220, height: 220 } },
    function(text) {
      sedangScan = false;
      qrScanner.stop().catch(function(){});

      document.getElementById('scan-result-text').textContent = text;
      document.getElementById('scan-result-box').style.display = 'block';
      var sel = document.getElementById('selectBarang');
      var cocok = false;
      if (sel) {
        for (var i = 0; i < sel.options.length; i++) {
          var kode = sel.options[i].getAttribute('data-kode') || '';
          if (kode === text || sel.options[i].text.indexOf(text) >= 0) {
            sel.value = sel.options[i].value;
            cocok = true;
            break;
          }
        }
      }
      if (cocok) {
        document.getElementById('scan-status').textContent = '✅ Barang ditemukan dan dipilih!';
        document.getElementById('scan-info').textContent = '✅ Dipilih dari scan: ' + text;
        setTimeout(tutupModalScan, 1200);
      } else {
        document.getElementById('scan-status').textContent = '⚠️ Kode "' + text + '" tidak ada di daftar barang.';
        document.getElementById('scan-info').textContent = '⚠️ Kode tidak cocok: ' + text;
      }
    },
    function() { /* ignore scan errors */ }
  ).then(function() {
    sedangScan = true;
    document.getElementById('scan-status').textContent = '🎥 Kamera aktif — arahkan ke barcode barang';
  }).catch(function(err) {
    sedangScan = false;
    var msg = 'Tidak bisa membuka kamera.';
    if (/permission|NotAllowed/i.test(err)) msg = 'Izin kamera ditolak. Buka Pengaturan browser → izinkan kamera.';
    else if (/NotFound/i.test(err)) msg = 'Tidak ada kamera pada perangkat ini.';
    document.getElementById('scan-status').textContent = msg;
    document.getElementById('reader').innerHTML = '<div style="padding:30px;text-align:center;color:#ef4444;font-size:.85rem">' + msg + '</div>';
  });
}
function tutupModalScan() {
  if (qrScanner && sedangScan) {
    qrScanner.stop().catch(function(){});
    sedangScan = false;
  }
  document.getElementById('modalScan').style.display = 'none';
  document.getElementById('reader').innerHTML = '';
}
document.getElementById('modalScan').addEventListener('click', function(e) {
  if (e.target === this) tutupModalScan();
});
</script>
<?php require_once '../../includes/footer.php'; ?>