<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); 
cekRole(['superadmin','admin']);
$page_title = 'Laporan'; 
$breadcrumb = 'Laporan'; 
$active_menu = 'laporan';
$tgl_dari = $_GET['dari'] ?? date('Y-m-01');
$tgl_ke   = $_GET['ke']   ?? date('Y-m-d');
$tipe     = $_GET['tipe'] ?? 'stok';
$data_stok = $pdo->query("SELECT b.*, k.nama_kategori FROM barang b LEFT JOIN kategori_barang k ON b.kategori_id=k.id ORDER BY b.nama_barang")->fetchAll();
$stmt = $pdo->prepare("SELECT a.*, p.nama, p.nip, p.jabatan FROM absensi a JOIN pegawai p ON a.pegawai_id = p.id WHERE a.tanggal BETWEEN ? AND ? ORDER BY a.tanggal DESC, p.nama");
$stmt->execute([$tgl_dari, $tgl_ke]);
$data_absensi = $stmt->fetchAll();
if ($tipe === 'absensi' && isset($_GET['export_absensi'])) {
    $format = $_GET['export_absensi'];
    if ($format === 'excel') {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="laporan_absensi_'.date('Ymd').'.xls"');
        echo "<table border='1'>";
        echo "<tr><th>Tanggal</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th></tr>";
        foreach ($data_absensi as $a) {
            echo "<tr>";
            echo "<td>".date('d/m/Y', strtotime($a['tanggal']))."</td>";
            echo "<td>".$a['nip']."</td>";
            echo "<td>".htmlspecialchars($a['nama'])."</td>";
            echo "<td>".htmlspecialchars($a['jabatan']??'—')."</td>";
            echo "<td>".($a['jam_masuk'] ? substr($a['jam_masuk'],0,5) : '—')."</td>";
            echo "<td>".($a['jam_pulang'] ? substr($a['jam_pulang'],0,5) : '—')."</td>";
            echo "<td>".ucfirst($a['status'])."</td>";
            echo "</tr>";
        }
        echo "</table>";
        exit;
    } elseif ($format === 'pdf') {
        ?>
        <!DOCTYPE html>
        <html>
        <head><title>Laporan Absensi</title><style>body{font-family:sans-serif;} table{border-collapse:collapse;width:100%} th,td{border:1px solid #ddd;padding:8px;text-align:left} th{background:#f2f2f2}</style></head>
        <body>
        <h2>Laporan Absensi <?= $tgl_dari ?> s/d <?= $tgl_ke ?></h2>
        <table>
            <thead><tr><th>Tanggal</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Jam Masuk</th><th>Jam Pulang</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($data_absensi as $a): ?>
            <tr>
                <td><?= date('d/m/Y', strtotime($a['tanggal'])) ?></td>
                <td><?= $a['nip'] ?></td>
                <td><?= htmlspecialchars($a['nama']) ?></td>
                <td><?= htmlspecialchars($a['jabatan']??'—') ?></td>
                <td><?= $a['jam_masuk'] ? substr($a['jam_masuk'],0,5) : '—' ?></td>
                <td><?= $a['jam_pulang'] ? substr($a['jam_pulang'],0,5) : '—' ?></td>
                <td><?= ucfirst($a['status']) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <script>window.print();</script>
        </body>
        </html>
        <?php
        exit;
    }
}
?>
<style>
/* Biar teks tabel laporan jadi hitam saat export PDF */
#tabelLaporanStok, 
#tabelLaporanStok td, 
#tabelLaporanStok th {
    color: #000 !important;
    background: #fff !important;
}
#tabelLaporanStok th {
    background: #f2f2f2 !important; /* biar header tetap abu-abu */
}
</style>
<?php require_once '../../includes/header.php'; ?>
<div class="card" style="margin-bottom:20px">
  <div class="card-header">
    <div class="card-title">📋 Laporan Sistem</div>
  </div>
  <div class="card-body">
    <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:20px;align-items:flex-end">
      <div><label class="form-label">Jenis Laporan</label>
        <select name="tipe" class="form-control">
          <option value="stok" <?= $tipe==='stok'?'selected':'' ?>>Laporan Stok Barang</option>
          <option value="absensi" <?= $tipe==='absensi'?'selected':'' ?>>Laporan Absensi</option>
        </select>
      </div>
      <?php if ($tipe==='absensi'): ?>
      <div><label class="form-label">Dari Tanggal</label><input type="date" name="dari" class="form-control" value="<?= $tgl_dari ?>"></div>
      <div><label class="form-label">Sampai</label><input type="date" name="ke" class="form-control" value="<?= $tgl_ke ?>"></div>
      <?php endif; ?>
      <div style="padding-top:24px;display:flex;gap:8px">
        <button type="submit" class="btn btn-primary btn-sm">🔍 Tampilkan</button>
        <?php if ($tipe === 'stok'): ?>
          <button type="button" onclick="exportExcelStok()" class="btn btn-teal btn-sm">📊 Export Excel</button>
          <button type="button" onclick="exportPDFStok()" class="btn btn-danger btn-sm">📄 Export PDF</button>
        <?php else: ?>
          <button type="button" onclick="window.location.href='?tipe=absensi&dari=<?= $tgl_dari ?>&ke=<?= $tgl_ke ?>&export_absensi=excel'" class="btn btn-teal btn-sm">📊 Export Excel</button>
          <button type="button" onclick="window.location.href='?tipe=absensi&dari=<?= $tgl_dari ?>&ke=<?= $tgl_ke ?>&export_absensi=pdf'" class="btn btn-danger btn-sm">📄 Export PDF</button>
        <?php endif; ?>
      </div>
    </form>
    <?php if ($tipe === 'stok'): ?>
    <div id="tabelLaporanStok" class="table-wrap">
      <table id="tblLaporanStok">
        <thead><tr><th>#</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Min</th><th>Satuan</th><th>Harga</th><th>Rak</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach($data_stok as $i => $b): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= htmlspecialchars($b['kode_barang']) ?></td>
            <td><?= htmlspecialchars($b['nama_barang']) ?></td>
            <td><?= htmlspecialchars($b['nama_kategori']??'—') ?></td>
            <td><?= number_format($b['stok']) ?></td>
            <td><?= $b['stok_minimum'] ?></td>
            <td><?= $b['satuan'] ?></td>
            <td>Rp <?= number_format($b['harga'],0,',','.') ?></td>
            <td><?= $b['lokasi_rak']??'—' ?></td>
            <td><?= $b['stok']<=$b['stok_minimum'] ? '<span class="badge badge-danger">Menipis</span>' : '<span class="badge badge-success">Aman</span>' ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div id="tabelLaporanAbsensi" class="table-wrap">
      <table id="tblLaporanAbsensi">
        <thead><tr><th>#</th><th>Tanggal</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Masuk</th><th>Pulang</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach($data_absensi as $i => $a): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><?= date('d/m/Y',strtotime($a['tanggal'])) ?></td>
            <td><?= $a['nip'] ?></td>
            <td><?= htmlspecialchars($a['nama']) ?></td>
            <td><?= htmlspecialchars($a['jabatan']??'—') ?></td>
            <td><?= $a['jam_masuk']?substr($a['jam_masuk'],0,5):'—' ?></td>
            <td><?= $a['jam_pulang']?substr($a['jam_pulang'],0,5):'—' ?></td>
            <td><span class="badge badge-<?= ['hadir'=>'success','izin'=>'warning','sakit'=>'info','alfa'=>'danger'][$a['status']] ?>"><?= ucfirst($a['status']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function exportExcelStok() {
  const tbl = document.getElementById('tblLaporanStok');
  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.table_to_sheet(tbl);
  XLSX.utils.book_append_sheet(wb, ws, 'Laporan_Stok');
  XLSX.writeFile(wb, 'laporan_stok_<?= date('Ymd') ?>.xlsx');
}
function exportPDFStok() {
  const el = document.getElementById('tabelLaporanStok');
  html2pdf().set({ margin:1, filename:'laporan_stok_<?= date('Ymd') ?>.pdf', jsPDF:{orientation:'landscape'} }).from(el).save();
}
</script>
<?php require_once '../../includes/footer.php'; ?>