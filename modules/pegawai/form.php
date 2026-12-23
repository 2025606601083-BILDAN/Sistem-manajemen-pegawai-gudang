<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); cekRole(['superadmin','admin']);
$id = $_GET['id'] ?? null;
$p = null;
if ($id) { $stmt=$pdo->prepare("SELECT * FROM pegawai WHERE id=?"); $stmt->execute([$id]); $p=$stmt->fetch(); }
$page_title = $id ? 'Edit Pegawai' : 'Tambah Pegawai';
$active_menu = 'pegawai';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = [trim($_POST['nip']),trim($_POST['nama']),trim($_POST['jabatan']),trim($_POST['departemen']),trim($_POST['no_telp']),trim($_POST['email']),trim($_POST['alamat']),$_POST['tanggal_masuk'],$_POST['status']];
    if ($id) {
        $pdo->prepare("UPDATE pegawai SET nip=?,nama=?,jabatan=?,departemen=?,no_telp=?,email=?,alamat=?,tanggal_masuk=?,status=? WHERE id=?")->execute(array_merge($data,[$id]));
    } else {
        $pdo->prepare("INSERT INTO pegawai (nip,nama,jabatan,departemen,no_telp,email,alamat,tanggal_masuk,status) VALUES (?,?,?,?,?,?,?,?,?)")->execute($data);
    }
    logAktivitas($pdo,$_SESSION['user_id'],($id?'Edit':'Tambah').' Pegawai',$data[1]);
    header('Location: index.php?success=Data+pegawai+tersimpan'); exit;
}
require_once '../../includes/header.php';
?>
<div class="card" style="max-width:650px">
  <div class="card-header"><div class="card-title"><?= $page_title ?></div><a href="index.php" class="btn btn-outline btn-sm">← Kembali</a></div>
  <div class="card-body">
    <form method="POST">
      <div class="grid-2">
        <div class="form-group"><label class="form-label">NIP *</label><input type="text" name="nip" class="form-control" required value="<?= htmlspecialchars($p['nip']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama" class="form-control" required value="<?= htmlspecialchars($p['nama']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Jabatan</label><input type="text" name="jabatan" class="form-control" value="<?= htmlspecialchars($p['jabatan']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Departemen</label><input type="text" name="departemen" class="form-control" value="<?= htmlspecialchars($p['departemen']??'') ?>"></div>
        <div class="form-group"><label class="form-label">No. Telepon</label><input type="text" name="no_telp" class="form-control" value="<?= htmlspecialchars($p['no_telp']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($p['email']??'') ?>"></div>
        <div class="form-group"><label class="form-label">Tanggal Masuk</label><input type="date" name="tanggal_masuk" class="form-control" value="<?= $p['tanggal_masuk']??'' ?>"></div>
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="aktif" <?= ($p['status']??'')==='aktif'?'selected':'' ?>>Aktif</option>
            <option value="nonaktif" <?= ($p['status']??'')==='nonaktif'?'selected':'' ?>>Non-Aktif</option>
          </select>
        </div>
      </div>
      <div class="form-group"><label class="form-label">Alamat</label><textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($p['alamat']??'') ?></textarea></div>
      <div style="display:flex;gap:10px"><button type="submit" class="btn btn-accent">💾 Simpan</button><a href="index.php" class="btn btn-outline">Batal</a></div>
    </form>
  </div>
</div>
<?php require_once '../../includes/footer.php'; ?>