<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); cekRole(['superadmin']);
$page_title = 'Manajemen User'; $breadcrumb = 'Sistem / Manajemen User'; $active_menu = 'user';
if (isset($_GET['hapus']) && $_GET['id'] != $_SESSION['user_id']) {
    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$_GET['id']]);
    logAktivitas($pdo, $_SESSION['user_id'], 'Hapus User', "ID: ".$_GET['id']);
    header('Location: index.php?success=User+berhasil+dihapus'); exit;
}
$users = $pdo->query("SELECT * FROM users ORDER BY role, nama_lengkap")->fetchAll();
require_once '../../includes/header.php';
?>
<div class="card">
  <div class="card-header">
    <div class="card-title">🔑 Daftar User</div>
    <button onclick="openModal('modalTambahUser')" class="btn btn-accent btn-sm">➕ Tambah User</button>
  </div>
  <div class="card-body" style="padding:0">
    <div class="table-wrap">
      <table>
        <thead><tr><th>#</th><th>Username</th><th>Nama Lengkap</th><th>Email</th><th>Role</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach($users as $i => $u): ?>
          <tr>
            <td><?= $i+1 ?></td>
            <td><code><?= htmlspecialchars($u['username']) ?></code></td>
            <td><?= htmlspecialchars($u['nama_lengkap']) ?></td>
            <td><?= htmlspecialchars($u['email']??'—') ?></td>
            <td>
              <?php $roleBadge=['superadmin'=>'orange','admin'=>'info','pegawai'=>'teal']; ?>
              <span class="badge badge-<?= $roleBadge[$u['role']] ?>"><?= ucfirst($u['role']) ?></span>
            </td>
            <td><span class="badge badge-<?= $u['status']==='aktif'?'success':'danger' ?>"><?= ucfirst($u['status']) ?></span></td>
            <td><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
            <td style="display:flex;gap:6px">
              <button onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)" class="btn btn-teal btn-xs">✏️ Edit</button>
              <button onclick="resetPass(<?= $u['id'] ?>, '<?= addslashes($u['username']) ?>')" class="btn btn-warning btn-xs">🔑 Reset</button>
              <?php if ($u['id'] != $_SESSION['user_id']): ?>
              <button onclick="konfirmasiHapus(<?= $u['id'] ?>,'<?= addslashes($u['username']) ?>','index.php')" class="btn btn-danger btn-xs">🗑️</button>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<div class="modal-overlay" id="modalTambahUser" style="display:none">
  <div class="modal-box">
    <div class="modal-header"><div class="modal-title">➕ Tambah User Baru</div><button class="modal-close" onclick="closeModal('modalTambahUser')">×</button></div>
    <div class="modal-body">
      <form method="POST" action="proses.php">
        <input type="hidden" name="aksi" value="tambah">
        <div class="grid-2">
          <div class="form-group"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_lengkap" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
          <div class="form-group"><label class="form-label">Role *</label>
            <select name="role" class="form-control">
              <option value="pegawai">Pegawai</option>
              <option value="admin">Admin</option>
              <option value="superadmin">Superadmin</option>
            </select>
          </div>
        </div>
        <div class="form-group"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-control"><option value="aktif">Aktif</option><option value="nonaktif">Non-Aktif</option></select>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-accent">💾 Simpan</button><button type="button" class="btn btn-outline" onclick="closeModal('modalTambahUser')">Batal</button></div>
      </form>
    </div>
  </div>
</div>
<div class="modal-overlay" id="modalEditUser" style="display:none">
  <div class="modal-box">
    <div class="modal-header"><div class="modal-title">✏️ Edit User</div><button class="modal-close" onclick="closeModal('modalEditUser')">×</button></div>
    <div class="modal-body">
      <form method="POST" action="proses.php">
        <input type="hidden" name="aksi" value="edit">
        <input type="hidden" name="id" id="editUserId">
        <div class="grid-2">
          <div class="form-group"><label class="form-label">Username</label><input type="text" id="editUsername" name="username" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" id="editNama" name="nama_lengkap" class="form-control" required></div>
          <div class="form-group"><label class="form-label">Email</label><input type="email" id="editEmail" name="email" class="form-control"></div>
          <div class="form-group"><label class="form-label">Role</label>
            <select id="editRole" name="role" class="form-control">
              <option value="pegawai">Pegawai</option>
              <option value="admin">Admin</option>
              <option value="superadmin">Superadmin</option>
            </select>
          </div>
        </div>
        <div class="form-group"><label class="form-label">Status</label>
          <select id="editStatus" name="status" class="form-control"><option value="aktif">Aktif</option><option value="nonaktif">Non-Aktif</option></select>
        </div>
        <div class="modal-footer"><button type="submit" class="btn btn-accent">💾 Update</button><button type="button" class="btn btn-outline" onclick="closeModal('modalEditUser')">Batal</button></div>
      </form>
    </div>
  </div>
</div>
<div class="modal-overlay" id="modalResetPass" style="display:none">
  <div class="modal-box" style="max-width:400px">
    <div class="modal-header"><div class="modal-title">🔑 Reset Password</div><button class="modal-close" onclick="closeModal('modalResetPass')">×</button></div>
    <div class="modal-body">
      <form method="POST" action="proses.php">
        <input type="hidden" name="aksi" value="reset_pass">
        <input type="hidden" name="id" id="resetUserId">
        <div class="form-group"><label class="form-label">Username</label><input type="text" id="resetUsername" class="form-control" readonly></div>
        <div class="form-group"><label class="form-label">Password Baru *</label><input type="password" name="password_baru" class="form-control" required minlength="6"></div>
        <div class="modal-footer"><button type="submit" class="btn btn-warning">🔑 Reset Password</button><button type="button" class="btn btn-outline" onclick="closeModal('modalResetPass')">Batal</button></div>
      </form>
    </div>
  </div>
</div>
<script>
function editUser(u) {
  document.getElementById('editUserId').value = u.id;
  document.getElementById('editUsername').value = u.username;
  document.getElementById('editNama').value = u.nama_lengkap;
  document.getElementById('editEmail').value = u.email || '';
  document.getElementById('editRole').value = u.role;
  document.getElementById('editStatus').value = u.status;
  openModal('modalEditUser');
}
function resetPass(id, username) {
  document.getElementById('resetUserId').value = id;
  document.getElementById('resetUsername').value = username;
  openModal('modalResetPass');
}
</script>
<?php require_once '../../includes/footer.php'; ?>