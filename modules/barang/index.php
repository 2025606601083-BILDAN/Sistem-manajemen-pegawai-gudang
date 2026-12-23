<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin();
$page_title  = 'Data Barang';
$breadcrumb  = 'Gudang / Data Barang';
$active_menu = 'barang';
if (isset($_GET['hapus']) && isset($_GET['id']) && isAdmin()) {
    $pdo->prepare("DELETE FROM barang WHERE id=?")->execute([(int)$_GET['id']]);
    logAktivitas($pdo, $_SESSION['user_id'], 'Hapus Barang', "ID: " . $_GET['id']);
    header('Location: index.php?success=Barang+berhasil+dihapus');
    exit;
}
$kategori_filter = $_GET['kategori'] ?? '';
$sql    = "SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori_barang k ON b.kategori_id=k.id WHERE 1=1";
$params = [];
if ($kategori_filter) {
    $sql .= " AND b.kategori_id=?";
    $params[] = $kategori_filter;
}
$sql .= " ORDER BY b.nama_barang ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$barangs = $stmt->fetchAll();
$kategoris = $pdo->query("SELECT * FROM kategori_barang ORDER BY nama_kategori")->fetchAll();
require_once '../../includes/header.php';
?>
<div class="card">
  <div class="card-header">
    <div class="card-title">📦 Daftar Barang
      <span class="badge badge-info" style="margin-left:8px"><?= count($barangs) ?> item</span>
    </div>
    <?php if(isAdmin()): ?>
    <a href="form.php" class="btn btn-accent btn-sm">➕ Tambah Barang</a>
    <?php endif; ?>
  </div>
  <div class="card-body">
    <div class="search-bar" style="margin-bottom:18px;flex-wrap:wrap;gap:10px">
      <div class="search-input" style="flex:1;min-width:200px;position:relative">
        <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none">🔍</span>
        <input type="text"
               id="searchInput"
               class="form-control"
               placeholder="Cari nama barang, kode, lokasi rak..."
               style="padding-left:38px">
      </div>
      <select class="form-control" style="width:180px"
              onchange="window.location.href='?kategori='+this.value">
        <option value="">Semua Kategori</option>
        <?php foreach($kategoris as $k): ?>
        <option value="<?= $k['id'] ?>" <?= $kategori_filter == $k['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($k['nama_kategori']) ?>
        </option>
        <?php endforeach; ?>
      </select>
      <?php if($kategori_filter): ?>
      <a href="index.php" class="btn btn-outline btn-sm">✕ Reset</a>
      <?php endif; ?>
    </div>
    <div id="searchInfo" style="font-size:.82rem;color:var(--text-muted);margin-bottom:10px"></div>
    <div class="table-wrap">
      <table id="tblBarang">
        <thead>
          <tr>
            <th>#</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Satuan</th>
            <th>Harga</th>
            <th>Rak</th>
            <th>Status</th>
            <?php if(isAdmin()): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($barangs)): ?>
          <tr><td colspan="10" style="text-align:center;padding:30px;color:var(--text-muted)">Belum ada data barang</td></tr>
          <?php endif; ?>
          <?php foreach($barangs as $i => $b): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><code style="font-size:.8rem"><?= htmlspecialchars($b['kode_barang']) ?></code></td>
            <td><strong><?= htmlspecialchars($b['nama_barang']) ?></strong></td>
            <td><span class="badge badge-info"><?= htmlspecialchars($b['nama_kategori'] ?? '—') ?></span></td>
            <td>
              <span class="<?= $b['stok'] <= $b['stok_minimum'] ? 'stok-warning' : 'stok-ok' ?>" style="font-weight:700">
                <?= number_format($b['stok']) ?>
              </span>
              <?php if($b['stok'] <= $b['stok_minimum']): ?>
              <span style="font-size:.7rem;color:var(--danger)"> ⚠️min:<?= $b['stok_minimum'] ?></span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($b['satuan']) ?></td>
            <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($b['lokasi_rak'] ?? '—') ?></td>
            <td>
              <?php if($b['stok'] <= $b['stok_minimum']): ?>
                <span class="badge badge-danger">⚠️ Menipis</span>
              <?php else: ?>
                <span class="badge badge-success">✅ Aman</span>
              <?php endif; ?>
            </td>
            <?php if(isAdmin()): ?>
            <td>
              <div style="display:flex;gap:4px;flex-wrap:wrap">
                <a href="barcode.php?id=<?= $b['id'] ?>" class="btn btn-outline btn-xs" title="Barcode">🔢</a>
                <a href="form.php?id=<?= $b['id'] ?>" class="btn btn-teal btn-xs">✏️</a>
                <button onclick="konfirmasiHapus(<?= $b['id'] ?>,'<?= addslashes($b['nama_barang']) ?>','index.php')"
                        class="btn btn-danger btn-xs">🗑️</button>
              </div>
            </td>
            <?php endif; ?>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
  var input = document.getElementById('searchInput');
  var table = document.getElementById('tblBarang');
  var info  = document.getElementById('searchInfo');
  var total = <?= count($barangs) ?>;
  if (!input || !table) return;
  input.addEventListener('input', function() {
    var kata = this.value.toLowerCase().trim();
    var rows = table.querySelectorAll('tbody tr');
    var found = 0;
    rows.forEach(function(row) {
      var match = row.textContent.toLowerCase().indexOf(kata) !== -1;
      row.style.display = (!kata || match) ? '' : 'none';
      if (match || !kata) found++;
    });
    info.innerHTML = kata
      ? '🔍 Ditemukan <strong>' + found + '</strong> dari <strong>' + total + '</strong> barang'
      : '';
  });
  input.focus();
});
</script>
<?php require_once '../../includes/footer.php'; ?>