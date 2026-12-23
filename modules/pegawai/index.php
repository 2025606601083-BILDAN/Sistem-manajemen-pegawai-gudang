<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin();
$page_title  = 'Data Pegawai';
$breadcrumb  = 'SDM / Data Pegawai';
$active_menu = 'pegawai';
if (isset($_GET['hapus']) && isset($_GET['id']) && isAdmin()) {
    $pdo->prepare("DELETE FROM pegawai WHERE id=?")->execute([(int)$_GET['id']]);
    logAktivitas($pdo, $_SESSION['user_id'], 'Hapus Pegawai', "ID: ".$_GET['id']);
    header('Location: index.php?success=Pegawai+berhasil+dihapus'); exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tautkan_user']) && isAdmin()) {
    $pegawai_id = (int)$_POST['pegawai_id'];
    $user_id    = (int)$_POST['user_id'];
    if ($user_id > 0) {
        $cek = $pdo->prepare("SELECT id, nama FROM pegawai WHERE user_id=? AND id != ?");
        $cek->execute([$user_id, $pegawai_id]);
        $sudah = $cek->fetch();
        if ($sudah) {
            header('Location: index.php?error=User+sudah+ditautkan+ke+pegawai+' . urlencode($sudah['nama']));
            exit;
        }
        $pdo->prepare("UPDATE pegawai SET user_id=? WHERE id=?")->execute([$user_id, $pegawai_id]);
        logAktivitas($pdo, $_SESSION['user_id'], 'Tautkan User ke Pegawai', "Pegawai ID: $pegawai_id, User ID: $user_id");
        header('Location: index.php?success=Akun+berhasil+ditautkan'); exit;
    } else {
        
        $pdo->prepare("UPDATE pegawai SET user_id=NULL WHERE id=?")->execute([$pegawai_id]);
        logAktivitas($pdo, $_SESSION['user_id'], 'Lepas Tautan User', "Pegawai ID: $pegawai_id");
        header('Location: index.php?success=Tautan+akun+berhasil+dilepas'); exit;
    }
}
$pegawais = $pdo->query("
    SELECT p.*, u.username, u.role as user_role
    FROM pegawai p
    LEFT JOIN users u ON p.user_id = u.id
    ORDER BY p.nama ASC
")->fetchAll();
$semua_users = [];
if (isAdmin()) {
    $semua_users = $pdo->query("SELECT id, username, nama_lengkap, role FROM users WHERE status='aktif' ORDER BY username")->fetchAll();
}
require_once '../../includes/header.php';
?>
<div class="card">
  <div class="card-header">
    <div class="card-title">👥 Daftar Pegawai
      <span class="badge badge-info" style="margin-left:8px"><?= count($pegawais) ?> pegawai</span>
    </div>
    <?php if(isAdmin()): ?>
    <a href="form.php" class="btn btn-accent btn-sm">➕ Tambah Pegawai</a>
    <?php endif; ?>
  </div>
  <div class="card-body">
    <div style="margin-bottom:16px;position:relative">
      <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);pointer-events:none">🔍</span>
      <input type="text" id="searchPeg" class="form-control"
             placeholder="Cari nama, NIP, jabatan..." style="padding-left:38px">
    </div>
    <div id="searchInfo" style="font-size:.82rem;color:var(--text-muted);margin-bottom:10px"></div>
    <div class="table-wrap">
      <table id="tblPegawai">
        <thead>
          <tr>
            <th>#</th>
            <th>NIP</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Departemen</th>
            <th>No. Telp</th>
            <th>Tgl Masuk</th>
            <th>Status</th>
            <th>Akun Terhubung</th>
            <?php if(isAdmin()): ?><th>Aksi</th><?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($pegawais)): ?>
          <tr><td colspan="10" style="text-align:center;padding:30px;color:var(--text-muted)">Belum ada data pegawai</td></tr>
          <?php endif; ?>
          <?php foreach($pegawais as $i => $p): ?>
          <tr data-status="<?= $p['status'] ?>">
            <td><?= $i+1 ?></td>
            <td><code><?= htmlspecialchars($p['nip']) ?></code></td>
            <td><strong><?= htmlspecialchars($p['nama']) ?></strong></td>
            <td><?= htmlspecialchars($p['jabatan']??'—') ?></td>
            <td><?= htmlspecialchars($p['departemen']??'—') ?></td>
            <td><?= htmlspecialchars($p['no_telp']??'—') ?></td>
            <td><?= $p['tanggal_masuk'] ? date('d/m/Y',strtotime($p['tanggal_masuk'])) : '—' ?></td>
            <td><span class="badge badge-<?= $p['status']==='aktif'?'success':'danger' ?>"><?= ucfirst($p['status']) ?></span></td>
            <td>
              <?php if ($p['username']): ?>
                <span class="badge badge-teal">@<?= htmlspecialchars($p['username']) ?></span>
                <div style="font-size:.72rem;color:var(--text-muted)"><?= ucfirst($p['user_role']) ?></div>
              <?php else: ?>
                <span class="badge badge-danger">Belum ditautkan</span>
              <?php endif; ?>
            </td>
            <?php if(isAdmin()): ?>
            <td>
              <div style="display:flex;gap:5px;flex-wrap:wrap">
                <button onclick="bukaModalTautkan(<?= $p['id'] ?>,'<?= addslashes($p['nama']) ?>',<?= $p['user_id'] ?? 'null' ?>)"
                        class="btn btn-primary btn-xs" title="Tautkan Akun">🔗 Tautkan</button>
                <a href="form.php?id=<?= $p['id'] ?>" class="btn btn-teal btn-xs">✏️</a>
                <button onclick="konfirmasiHapus(<?= $p['id'] ?>,'<?= addslashes($p['nama']) ?>','index.php')"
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
<?php if(isAdmin()): ?>
<div class="modal-overlay" id="modalTautkan" style="display:none">
  <div class="modal-box" style="max-width:460px">
    <div class="modal-header">
      <div class="modal-title">🔗 Tautkan Akun User ke Pegawai</div>
      <button class="modal-close" onclick="closeModal('modalTautkan')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="tautkan_user" value="1">
        <input type="hidden" name="pegawai_id" id="tautPegawaiId">

        <div style="background:var(--bg);padding:14px;border-radius:var(--radius-sm);margin-bottom:18px">
          <div style="font-size:.82rem;color:var(--text-muted)">Pegawai yang akan ditautkan:</div>
          <div style="font-weight:700;font-size:1rem;margin-top:4px" id="tautNamaPegawai"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Pilih Akun User *</label>
          <select name="user_id" id="tautUserId" class="form-control" required>
            <option value="0">— Lepas Tautan (tidak ada akun) —</option>
            <?php foreach($semua_users as $u): ?>
            <option value="<?= $u['id'] ?>" data-role="<?= $u['role'] ?>">
              @<?= htmlspecialchars($u['username']) ?> — <?= htmlspecialchars($u['nama_lengkap']) ?> (<?= ucfirst($u['role']) ?>)
            </option>
            <?php endforeach; ?>
          </select>
          <small style="color:var(--text-muted);margin-top:6px;display:block">
            💡 Pilih akun dengan role <strong>Pegawai</strong> agar bisa menggunakan fitur absensi mandiri.
          </small>
        </div>
        <div id="peringatanRole" style="display:none;background:rgba(245,158,11,.15);border:1px solid rgba(245,158,11,.3);color:#92400e;padding:10px 14px;border-radius:var(--radius-sm);font-size:.85rem;margin-bottom:14px">
          ⚠️ Akun yang dipilih bukan role <strong>Pegawai</strong>. Fitur absen mandiri tidak akan muncul untuk role Admin/Superadmin.
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-accent">🔗 Simpan Tautan</button>
          <button type="button" class="btn btn-outline" onclick="closeModal('modalTautkan')">Batal</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<script>
function bukaModalTautkan(pegawaiId, namaPegawai, currentUserId) {
  document.getElementById('tautPegawaiId').value    = pegawaiId;
  document.getElementById('tautNamaPegawai').textContent = namaPegawai;

  var sel = document.getElementById('tautUserId');
  if (currentUserId) {
    sel.value = currentUserId;
  } else {
    sel.value = '0';
  }
  cekRoleUser();
  openModal('modalTautkan');
}
function cekRoleUser() {
  var sel   = document.getElementById('tautUserId');
  var warn  = document.getElementById('peringatanRole');
  if (!sel || !warn) return;
  var opt   = sel.options[sel.selectedIndex];
  var role  = opt ? opt.getAttribute('data-role') : '';
  warn.style.display = (role && role !== 'pegawai' && sel.value !== '0') ? '' : 'none';
}
document.addEventListener('DOMContentLoaded', function() {
  var sel = document.getElementById('tautUserId');
  if (sel) sel.addEventListener('change', cekRoleUser);
  var input = document.getElementById('searchPeg');
  var table = document.getElementById('tblPegawai');
  var info  = document.getElementById('searchInfo');
  var total = <?= count($pegawais) ?>;
  if (input && table) {
    input.addEventListener('input', function() {
      var kata  = this.value.toLowerCase().trim();
      var rows  = table.querySelectorAll('tbody tr[data-status]');
      var found = 0;
      rows.forEach(function(row) {
        var match = !kata || row.textContent.toLowerCase().indexOf(kata) !== -1;
        row.style.display = match ? '' : 'none';
        if (match) found++;
      });
      info.innerHTML = kata
        ? '🔍 Ditemukan <strong>' + found + '</strong> dari <strong>' + total + '</strong> pegawai'
        : '';
    });
    input.focus();
  }
});
</script>
<?php require_once '../../includes/footer.php'; ?>