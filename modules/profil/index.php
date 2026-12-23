<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin();

$page_title  = 'Profil Saya';
$breadcrumb  = 'Akun / Profil';
$active_menu = 'profil';
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) {
    session_destroy();
    header('Location: ../../login.php?error=Sesi+tidak+valid');
    exit;
}
if (($_POST['aksi'] ?? '') === 'update_profil') {
    $nama      = trim($_POST['nama_lengkap'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $foto_path = $user['foto_profil'] ?? null;
    if (!empty($_FILES['foto']['name']) && $_FILES['foto']['error'] === 0) {
        $ext       = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed   = ['jpg', 'jpeg', 'png'];
        $max_size  = 2 * 1024 * 1024;
        if (!in_array($ext, $allowed)) {
            header('Location: index.php?error=Format+foto+harus+JPG+atau+PNG');
            exit;
        }
        if ($_FILES['foto']['size'] > $max_size) {
            header('Location: index.php?error=Ukuran+foto+maksimal+2MB');
            exit;
        }
        $nama_file  = 'profil_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
        $upload_dir = '../../assets/img/profil/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_dir . $nama_file)) {
            $foto_path = 'assets/img/profil/' . $nama_file;
        }
    }
    $pdo->prepare("UPDATE users SET nama_lengkap=?, email=?, foto_profil=? WHERE id=?")
        ->execute([$nama, $email, $foto_path, $_SESSION['user_id']]);
    $_SESSION['nama'] = $nama;
    $_SESSION['foto'] = $foto_path ?? '';
    logAktivitas($pdo, $_SESSION['user_id'], 'Update Profil', 'Perubahan data profil');
    header('Location: index.php?success=Profil+berhasil+diperbarui');
    exit;
}
if (($_POST['aksi'] ?? '') === 'ganti_pass') {
    $pass_lama = $_POST['password_lama'] ?? '';
    $pass_baru = $_POST['password_baru'] ?? '';
    $konfirm   = $_POST['konfirmasi'] ?? '';
    if (!password_verify($pass_lama, $user['password'])) {
        header('Location: index.php?error=Password+lama+salah');
        exit;
    }
    if (strlen($pass_baru) < 6) {
        header('Location: index.php?error=Password+baru+minimal+6+karakter');
        exit;
    }
    if ($pass_baru !== $konfirm) {
        header('Location: index.php?error=Konfirmasi+password+tidak+cocok');
        exit;
    }
    $hash = password_hash($pass_baru, PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $_SESSION['user_id']]);
    logAktivitas($pdo, $_SESSION['user_id'], 'Ganti Password', 'Password berhasil diubah');
    header('Location: index.php?success=Password+berhasil+diubah');
    exit;
}
require_once '../../includes/header.php';
$nama_tampil   = htmlspecialchars($user['nama_lengkap'] ?? '');
$email_tampil  = htmlspecialchars($user['email'] ?? '');
$uname_tampil  = htmlspecialchars($user['username'] ?? '');
$role_tampil   = ucfirst($user['role'] ?? 'pegawai');
$status        = $user['status'] ?? 'aktif';
$created       = !empty($user['created_at']) ? date('d M Y', strtotime($user['created_at'])) : '-';
$foto_src      = BASE_URL . ((!empty($user['foto_profil'])) ? $user['foto_profil'] : 'assets/img/default-avatar.svg');
?>
<div class="grid-2" style="max-width:900px">
  <div class="card">
    <div class="card-header">
      <div class="card-title">👤 Data Profil</div>
    </div>
    <div class="card-body">
      <div style="text-align:center;margin-bottom:24px">
        
        <div id="avatar-display" style="width:90px;height:90px;border-radius:50%;margin:0 auto 12px;overflow:hidden;border:3px solid var(--accent);background:var(--primary);display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:var(--accent);font-family:'Poppins',sans-serif">
          <?php
            if (!empty($user['foto_profil']) && file_exists('../../' . $user['foto_profil'])): ?>
            <img src="<?= $foto_src ?>" style="width:100%;height:100%;object-fit:cover">
          <?php else:
            
            $words    = explode(' ', $user['nama_lengkap'] ?? 'U');
            $inisial  = strtoupper(substr($words[0], 0, 1));
            if (isset($words[1])) $inisial .= strtoupper(substr($words[1], 0, 1));
            echo $inisial;
          endif; ?>
        </div>
        <div style="font-size:1.1rem;font-weight:700"><?= $nama_tampil ?></div>
        <span class="badge badge-orange" style="margin-top:6px"><?= $role_tampil ?></span>
      </div>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="aksi" value="update_profil">
        <div class="form-group">
          <label class="form-label">Nama Lengkap *</label>
          <input type="text" name="nama_lengkap" class="form-control" value="<?= $nama_tampil ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" value="<?= $email_tampil ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Username (tidak bisa diubah)</label>
          <input type="text" class="form-control" value="<?= $uname_tampil ?>" readonly
                 style="opacity:.6;cursor:not-allowed">
        </div>
        <div class="form-group">
          <label class="form-label">Foto Profil</label>
          <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png">
          <small style="color:var(--text-muted)">Format: JPG/PNG, maks 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%;padding:12px">
          💾 Simpan Perubahan
        </button>
      </form>
    </div>
  </div>
  <div class="card">
    <div class="card-header">
      <div class="card-title">🔑 Ganti Password</div>
    </div>
    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="aksi" value="ganti_pass">
        <div class="form-group">
          <label class="form-label">Password Lama *</label>
          <input type="password" name="password_lama" class="form-control" required
                 placeholder="Masukkan password lama">
        </div>
        <div class="form-group">
          <label class="form-label">Password Baru *</label>
          <input type="password" name="password_baru" class="form-control" required
                 minlength="6" placeholder="Minimal 6 karakter">
        </div>
        <div class="form-group">
          <label class="form-label">Konfirmasi Password Baru *</label>
          <input type="password" name="konfirmasi" class="form-control" required
                 minlength="6" placeholder="Ulangi password baru">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px">
          🔑 Ganti Password
        </button>
      </form>
      <div style="margin-top:24px;padding:16px;background:var(--bg);border-radius:var(--radius-sm)">
        <div style="font-size:.8rem;font-weight:700;margin-bottom:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.5px">
          Info Akun
        </div>
        <div style="font-size:.85rem;margin-bottom:6px">
          🕐 Terdaftar: <strong><?= $created ?></strong>
        </div>
        <div style="font-size:.85rem">
          ✅ Status:
          <span class="badge badge-<?= $status === 'aktif' ? 'success' : 'danger' ?>">
            <?= ucfirst($status) ?>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once '../../includes/footer.php'; ?>