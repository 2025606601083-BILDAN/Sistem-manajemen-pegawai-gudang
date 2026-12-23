<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin();
$page_title  = 'Absensi Digital';
$breadcrumb  = 'SDM / Absensi';
$active_menu = 'absensi';
$my_pegawai = null;
if ($_SESSION['role'] === 'pegawai') {
    $stmt = $pdo->prepare("
        SELECT p.* FROM pegawai p
        JOIN users u ON p.user_id = u.id
        WHERE u.id = ? AND p.status = 'aktif'
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $my_pegawai = $stmt->fetch();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi_absen']) && $my_pegawai) {
    $tipe       = $_POST['tipe'] ?? '';
    $pegawai_id = $my_pegawai['id'];
    $tgl        = date('Y-m-d');
    $jam        = date('H:i:s');
    $cek = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id=? AND tanggal=?");
    $cek->execute([$pegawai_id, $tgl]);
    $absen = $cek->fetch();
    if ($tipe === 'masuk') {
        if (!$absen) {
            $pdo->prepare("INSERT INTO absensi (pegawai_id,tanggal,jam_masuk,status) VALUES (?,?,?,'hadir')")
                ->execute([$pegawai_id, $tgl, $jam]);
            logAktivitas($pdo, $_SESSION['user_id'], 'Absen Masuk', 'Jam: '.$jam);
            $_SESSION['success'] = 'Absen masuk berhasil pukul '.substr($jam,0,5);
        } else {
            $_SESSION['error'] = 'Sudah absen masuk hari ini pukul '.substr($absen['jam_masuk'],0,5);
        }
    } elseif ($tipe === 'pulang') {
        if ($absen && !$absen['jam_pulang']) {
            $pdo->prepare("UPDATE absensi SET jam_pulang=? WHERE id=?")->execute([$jam, $absen['id']]);
            logAktivitas($pdo, $_SESSION['user_id'], 'Absen Pulang', 'Jam: '.$jam);
            $_SESSION['success'] = 'Absen pulang berhasil pukul '.substr($jam,0,5);
        } elseif ($absen && $absen['jam_pulang']) {
            $_SESSION['error'] = 'Sudah absen pulang hari ini.';
        } else {
            $_SESSION['error'] = 'Belum absen masuk, tidak bisa absen pulang.';
        }
    }
    header('Location: index.php'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status']) && isAdmin()) {
    $pdo->prepare("UPDATE absensi SET status=?,keterangan=? WHERE id=?")
        ->execute([$_POST['status'], trim($_POST['keterangan']??''), (int)$_POST['absensi_id']]);
    header('Location: index.php?success=Status+absensi+diperbarui'); exit;
}
if (isset($_GET['hapus']) && isAdmin()) {
    $pdo->prepare("DELETE FROM absensi WHERE id=?")->execute([(int)$_GET['id']]);
    header('Location: index.php?success=Data+absensi+dihapus'); exit;
}
$tgl_filter = $_GET['tgl'] ?? date('Y-m-d');
$stmt = $pdo->prepare("
    SELECT a.*, p.nama, p.nip, p.jabatan
    FROM absensi a JOIN pegawai p ON a.pegawai_id=p.id
    WHERE a.tanggal=? ORDER BY p.nama ASC
");
$stmt->execute([$tgl_filter]);
$absensi_list = $stmt->fetchAll();
$stat = ['hadir'=>0,'izin'=>0,'sakit'=>0,'alfa'=>0];
foreach($absensi_list as $a) $stat[$a['status']] = ($stat[$a['status']]??0)+1;
require_once '../../includes/header.php';
?>
<?php if(isset($_SESSION['success'])): ?>
<div style="background:rgba(34,197,94,.15);border:1px solid rgba(34,197,94,.3);color:#16a34a;padding:12px 18px;border-radius:var(--radius-sm);margin-bottom:16px">
  ✅ <?= htmlspecialchars($_SESSION['success']) ?><?php unset($_SESSION['success']); ?>
</div>
<?php endif; ?>
<?php if(isset($_SESSION['error'])): ?>
<div style="background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.3);color:#b91c1c;padding:12px 18px;border-radius:var(--radius-sm);margin-bottom:16px">
  ⚠️ <?= htmlspecialchars($_SESSION['error']) ?><?php unset($_SESSION['error']); ?>
</div>
<?php endif; ?>
<?php if ($_SESSION['role'] === 'pegawai'): ?>
  <?php if (!$my_pegawai): ?>
  <div style="background:rgba(245,158,11,.15);border:1px solid rgba(245,158,11,.3);color:#92400e;padding:16px 20px;border-radius:var(--radius-sm);margin-bottom:20px">
    ⚠️ <strong>Akun kamu belum ditautkan ke data pegawai.</strong>
    Hubungi Admin untuk menautkan akun kamu di menu <strong>Data Pegawai</strong>.
  </div>
  <?php else: ?>
  <?php
    $cek_hari = $pdo->prepare("SELECT * FROM absensi WHERE pegawai_id=? AND tanggal=?");
    $cek_hari->execute([$my_pegawai['id'], date('Y-m-d')]);
    $absen_hari_ini = $cek_hari->fetch();
  ?>
  <div class="card" style="max-width:460px;margin-bottom:24px">
    <div class="card-header">
      <div class="card-title">✅ Absensi Saya — <?= date('d M Y') ?></div>
    </div>
    <div class="card-body" style="text-align:center;padding:28px">
      <div style="font-size:2.8rem;font-weight:800;color:var(--accent);font-family:'Poppins',sans-serif" id="jamSekarang">--:--:--</div>
      <div style="color:var(--text-muted);margin-bottom:20px"><?= date('l, d F Y') ?></div>

      <div style="background:var(--bg);border-radius:var(--radius-sm);padding:12px 16px;margin-bottom:20px;text-align:left">
        <div style="font-size:.82rem;color:var(--text-muted)">👤 Nama</div>
        <div style="font-weight:700"><?= htmlspecialchars($my_pegawai['nama']) ?></div>
        <div style="font-size:.82rem;color:var(--text-muted);margin-top:6px">🪪 NIP</div>
        <div style="font-weight:600"><?= htmlspecialchars($my_pegawai['nip']) ?></div>
      </div>
      <?php if (!$absen_hari_ini): ?>
        <form method="POST">
          <input type="hidden" name="aksi_absen" value="1">
          <input type="hidden" name="tipe" value="masuk">
          <button type="submit" class="btn btn-success" style="width:100%;padding:14px;font-size:1rem">
            🟢 Absen Masuk Sekarang
          </button>
        </form>
      <?php elseif (!$absen_hari_ini['jam_pulang']): ?>
        <div style="margin-bottom:14px">
          <span class="badge badge-success" style="font-size:.9rem;padding:8px 16px">
            ✅ Masuk: <?= substr($absen_hari_ini['jam_masuk'],0,5) ?>
          </span>
        </div>
        <form method="POST">
          <input type="hidden" name="aksi_absen" value="1">
          <input type="hidden" name="tipe" value="pulang">
          <button type="submit" class="btn btn-warning" style="width:100%;padding:14px;font-size:1rem">
            🔴 Absen Pulang Sekarang
          </button>
        </form>
      <?php else: ?>
        <span class="badge badge-success" style="font-size:.9rem;padding:8px 16px;display:block;margin-bottom:8px">
          ✅ Masuk: <?= substr($absen_hari_ini['jam_masuk'],0,5) ?>
        </span>
        <span class="badge badge-info" style="font-size:.9rem;padding:8px 16px;display:block">
          🏁 Pulang: <?= substr($absen_hari_ini['jam_pulang'],0,5) ?>
        </span>
        <p style="color:var(--success);font-weight:600;margin-top:12px">✅ Absensi hari ini sudah lengkap!</p>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
<?php endif; ?>
<div class="card">
  <div class="card-header">
    <div class="card-title">📋 Rekap Absensi</div>
    <form method="GET" style="display:flex;gap:8px;align-items:center">
      <input type="date" name="tgl" class="form-control" value="<?= $tgl_filter ?>" style="width:160px">
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>
  </div>
  <div style="display:grid;grid-template-columns:repeat(4,1fr);border-bottom:1px solid var(--border)">
    <?php foreach(['hadir'=>['success','✅'],'izin'=>['warning','🟡'],'sakit'=>['info','🔵'],'alfa'=>['danger','🔴']] as $s=>[$cls,$ico]): ?>
    <div style="text-align:center;padding:14px;border-right:1px solid var(--border)">
      <div style="font-size:1.6rem;font-weight:800;color:var(--text)"><?= $stat[$s] ?></div>
      <div style="font-size:.75rem;color:var(--text-muted)"><?= $ico ?> <?= ucfirst($s) ?></div>
    </div>
    <?php endforeach; ?>
  </div>
  <div style="padding:14px 18px;border-bottom:1px solid var(--border)">
    <input type="text" id="searchAbsensi" class="form-control" placeholder="🔍 Cari nama pegawai...">
  </div>
  <div class="table-wrap">
    <table id="tblAbsensi">
      <thead>
        <tr>
          <th>NIP</th><th>Nama</th><th>Jabatan</th>
          <th>Masuk</th><th>Pulang</th><th>Status</th>
          <th>Keterangan</th>
          <?php if(isAdmin()): ?><th>Aksi</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($absensi_list)): ?>
        <tr><td colspan="8" style="text-align:center;padding:24px;color:var(--text-muted)">
          Tidak ada data untuk <?= date('d M Y', strtotime($tgl_filter)) ?>
        </td></tr>
        <?php endif; ?>
        <?php foreach($absensi_list as $a):
          $bm = ['hadir'=>'success','izin'=>'warning','sakit'=>'info','alfa'=>'danger'];
        ?>
        <tr>
          <td><code><?= htmlspecialchars($a['nip']) ?></code></td>
          <td><strong><?= htmlspecialchars($a['nama']) ?></strong></td>
          <td><?= htmlspecialchars($a['jabatan']??'—') ?></td>
          <td><?= $a['jam_masuk'] ? substr($a['jam_masuk'],0,5) : '—' ?></td>
          <td><?= $a['jam_pulang'] ? substr($a['jam_pulang'],0,5) : '—' ?></td>
          <td><span class="badge badge-<?= $bm[$a['status']]??'info' ?>"><?= ucfirst($a['status']) ?></span></td>
          <td><?= htmlspecialchars($a['keterangan']??'—') ?></td>
          <?php if(isAdmin()): ?>
          <td style="display:flex;gap:6px">
            <button onclick="editAbsensi(<?= $a['id'] ?>,'<?= $a['status'] ?>','<?= addslashes($a['keterangan']??'') ?>')"
                    class="btn btn-teal btn-xs">✏️ Edit</button>
            <button onclick="konfirmasiHapus(<?= $a['id'] ?>,'absensi <?= addslashes($a['nama']) ?>','index.php')"
                    class="btn btn-danger btn-xs">🗑️</button>
          </td>
          <?php endif; ?>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php if(isAdmin()): ?>
<div class="modal-overlay" id="modalEditAbsensi" style="display:none">
  <div class="modal-box" style="max-width:400px">
    <div class="modal-header">
      <div class="modal-title">✏️ Edit Status Absensi</div>
      <button class="modal-close" onclick="closeModal('modalEditAbsensi')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="update_status" value="1">
        <input type="hidden" name="absensi_id" id="editAbsensiId">
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" id="editStatus" class="form-control">
            <option value="hadir">✅ Hadir</option>
            <option value="izin">🟡 Izin</option>
            <option value="sakit">🔵 Sakit</option>
            <option value="alfa">🔴 Alfa</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Keterangan</label>
          <textarea name="keterangan" id="editKet" class="form-control" rows="2"></textarea>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-accent">💾 Simpan</button>
          <button type="button" class="btn btn-outline" onclick="closeModal('modalEditAbsensi')">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<script>
function updateJam() {
  var el = document.getElementById('jamSekarang');
  if (el) el.textContent = new Date().toLocaleTimeString('id-ID');
}
setInterval(updateJam, 1000); updateJam();
function editAbsensi(id, status, ket) {
  document.getElementById('editAbsensiId').value = id;
  document.getElementById('editStatus').value    = status;
  document.getElementById('editKet').value       = ket;
  openModal('modalEditAbsensi');
}
document.addEventListener('DOMContentLoaded', function() {
  var input = document.getElementById('searchAbsensi');
  var table = document.getElementById('tblAbsensi');
  if (input && table) {
    input.addEventListener('input', function() {
      var kata = this.value.toLowerCase();
      table.querySelectorAll('tbody tr').forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().indexOf(kata) !== -1 ? '' : 'none';
      });
    });
  }
});
</script>
<?php require_once '../../includes/footer.php'; ?>