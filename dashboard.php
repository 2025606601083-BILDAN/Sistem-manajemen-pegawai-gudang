<?php
require_once 'config/database.php';
require_once 'config/session.php';
cekLogin();

$page_title = 'Dashboard';
$breadcrumb = 'Beranda / Dashboard';
$active_menu = 'dashboard';


$total_barang   = $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
$stok_menipis   = $pdo->query("SELECT COUNT(*) FROM barang WHERE stok <= stok_minimum")->fetchColumn();
$pegawai_aktif  = $pdo->query("SELECT COUNT(*) FROM pegawai WHERE status='aktif'")->fetchColumn();
$absensi_hari   = $pdo->prepare("SELECT COUNT(*) FROM absensi WHERE tanggal=? AND status='hadir'");
$absensi_hari->execute([date('Y-m-d')]);
$hadir_hari_ini = $absensi_hari->fetchColumn();


$transaksi_terbaru = $pdo->query("
    SELECT t.*, b.nama_barang, b.kode_barang, u.nama_lengkap
    FROM transaksi t
    JOIN barang b ON t.barang_id = b.id
    JOIN users u ON t.user_id = u.id
    ORDER BY t.created_at DESC LIMIT 5
")->fetchAll();


$grafik_data = $pdo->query("
    SELECT k.nama_kategori, SUM(b.stok) as total_stok, COUNT(b.id) as jumlah_item
    FROM kategori_barang k
    LEFT JOIN barang b ON k.id = b.kategori_id
    GROUP BY k.id, k.nama_kategori
")->fetchAll();


$stok_rendah = $pdo->query("
    SELECT nama_barang, stok, stok_minimum FROM barang
    WHERE stok <= stok_minimum ORDER BY stok ASC LIMIT 5
")->fetchAll();

require_once 'includes/header.php';
?>


<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon blue">📦</div>
    <div class="stat-info">
      <div class="stat-num"><?= number_format($total_barang) ?></div>
      <div class="stat-label">Total Jenis Barang</div>
      <div class="stat-sub">↑ Data gudang</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon red">⚠️</div>
    <div class="stat-info">
      <div class="stat-num"><?= number_format($stok_menipis) ?></div>
      <div class="stat-label">Stok Menipis</div>
      <div class="stat-sub" style="color:var(--danger)">Perlu restock</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon teal">👥</div>
    <div class="stat-info">
      <div class="stat-num"><?= number_format($pegawai_aktif) ?></div>
      <div class="stat-label">Pegawai Aktif</div>
      <div class="stat-sub">Total terdaftar</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon green">✅</div>
    <div class="stat-info">
      <div class="stat-num"><?= number_format($hadir_hari_ini) ?></div>
      <div class="stat-label">Hadir Hari Ini</div>
      <div class="stat-sub"><?= date('d M Y') ?></div>
    </div>
  </div>
</div>


<div class="grid-charts">
  <div class="card">
    <div class="card-header">
      <div class="card-title">📊 Stok Barang per Kategori</div>
    </div>
    <div class="card-body">
      <canvas id="chartStok" height="120"></canvas>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <div class="card-title">⚠️ Stok Menipis</div>
    </div>
    <div class="card-body" style="padding:0">
      <?php if (empty($stok_rendah)): ?>
        <div style="padding:20px;text-align:center;color:var(--success)">✅ Semua stok aman</div>
      <?php else: ?>
        <?php foreach ($stok_rendah as $b): ?>
        <div style="padding:12px 18px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
          <div>
            <div style="font-size:.85rem;font-weight:600"><?= htmlspecialchars($b['nama_barang']) ?></div>
            <div style="font-size:.75rem;color:var(--text-muted)">Min: <?= $b['stok_minimum'] ?></div>
          </div>
          <span class="badge badge-danger"><?= $b['stok'] ?> unit</span>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>


<div class="card">
  <div class="card-header">
    <div class="card-title">🔄 5 Transaksi Terakhir</div>
    <a href="modules/transaksi/index.php" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Kode Transaksi</th>
            <th>Barang</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Oleh</th>
            <th>Waktu</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($transaksi_terbaru as $t): ?>
          <tr>
            <td><code><?= htmlspecialchars($t['kode_transaksi']) ?></code></td>
            <td><?= htmlspecialchars($t['nama_barang']) ?></td>
            <td>
              <?php if ($t['jenis'] === 'masuk'): ?>
                <span class="badge badge-success">↑ Masuk</span>
              <?php else: ?>
                <span class="badge badge-danger">↓ Keluar</span>
              <?php endif; ?>
            </td>
            <td><?= number_format($t['jumlah']) ?></td>
            <td><?= htmlspecialchars($t['nama_lengkap']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

const labels = <?= json_encode(array_column($grafik_data, 'nama_kategori')) ?>;
const data   = <?= json_encode(array_column($grafik_data, 'total_stok')) ?>;
new Chart(document.getElementById('chartStok'), {
  type: 'bar',
  data: {
    labels,
    datasets: [{
      label: 'Total Stok',
      data,
      backgroundColor: ['#3b82f6','#f97316','#14b8a6','#f59e0b','#8b5cf6'],
      borderRadius: 8,
    }]
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: { y: { beginAtZero: true } }
  }
});


<?php if ($stok_menipis > 0): ?>
document.getElementById('notif-dot').style.display = 'block';
setTimeout(() => {
  showToast('warning', '⚠️ Ada <?= $stok_menipis ?> barang dengan stok menipis! Segera lakukan restock.');
}, 1500);
<?php endif; ?>
</script>

<?php require_once 'includes/footer.php'; ?>
