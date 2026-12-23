<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); cekRole(['superadmin','admin']);
$id = $_GET['id'] ?? null;
$barang = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM barang WHERE id=?");
    $stmt->execute([$id]);
    $barang = $stmt->fetch();
}
$page_title  = $id ? 'Edit Barang' : 'Tambah Barang';
$breadcrumb  = 'Gudang / Data Barang / ' . $page_title;
$active_menu = 'barang';
$kategoris   = $pdo->query("SELECT * FROM kategori_barang ORDER BY nama_kategori")->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'kode_barang'   => strtoupper(trim($_POST['kode_barang'])),
        'nama_barang'   => trim($_POST['nama_barang']),
        'kategori_id'   => $_POST['kategori_id'] ?: null,
        'satuan'        => trim($_POST['satuan']),
        'stok'          => (int)$_POST['stok'],
        'stok_minimum'  => (int)$_POST['stok_minimum'],
        'harga'         => str_replace(['.',','],['',''],$_POST['harga']),
        'lokasi_rak'    => trim($_POST['lokasi_rak']),
        'deskripsi'     => trim($_POST['deskripsi']),
    ];
    if ($id) {
        $stmt = $pdo->prepare("UPDATE barang SET kode_barang=?,nama_barang=?,kategori_id=?,satuan=?,stok=?,stok_minimum=?,harga=?,lokasi_rak=?,deskripsi=? WHERE id=?");
        $stmt->execute(array_values($data) + [9 => $id]);
        logAktivitas($pdo, $_SESSION['user_id'], 'Edit Barang', $data['nama_barang']);
    } else {
        $stmt = $pdo->prepare("INSERT INTO barang (kode_barang,nama_barang,kategori_id,satuan,stok,stok_minimum,harga,lokasi_rak,deskripsi) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute(array_values($data));
        logAktivitas($pdo, $_SESSION['user_id'], 'Tambah Barang', $data['nama_barang']);
    }
    header('Location: index.php?success=Data+barang+berhasil+disimpan');
    exit;
}
require_once '../../includes/header.php';
?>
<div class="card" style="max-width:700px">
  <div class="card-header">
    <div class="card-title"><?= $page_title ?></div>
    <a href="index.php" class="btn btn-outline btn-sm">← Kembali</a>
  </div>
  <div class="card-body">
    <form method="POST">
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Kode Barang *</label>
          <input type="text" name="kode_barang" class="form-control" required maxlength="50"
                 value="<?= htmlspecialchars($barang['kode_barang'] ?? '') ?>" placeholder="BRG-001">
        </div>
        <div class="form-group">
          <label class="form-label">Nama Barang *</label>
          <input type="text" name="nama_barang" class="form-control" required maxlength="150"
                 value="<?= htmlspecialchars($barang['nama_barang'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select name="kategori_id" class="form-control">
            <option value="">— Pilih Kategori —</option>
            <?php foreach($kategoris as $k): ?>
            <option value="<?= $k['id'] ?>" <?= ($barang['kategori_id']??'')==$k['id']?'selected':'' ?>><?= htmlspecialchars($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Satuan *</label>
          <input type="text" name="satuan" class="form-control" required value="<?= htmlspecialchars($barang['satuan'] ?? 'pcs') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Stok Saat Ini</label>
          <input type="number" name="stok" class="form-control" min="0" value="<?= $barang['stok'] ?? 0 ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Stok Minimum (Alert)</label>
          <input type="number" name="stok_minimum" class="form-control" min="0" value="<?= $barang['stok_minimum'] ?? 5 ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Harga (Rp)</label>
          <input type="number" name="harga" class="form-control" min="0" value="<?= $barang['harga'] ?? 0 ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Lokasi Rak</label>
          <input type="text" name="lokasi_rak" class="form-control" value="<?= htmlspecialchars($barang['lokasi_rak'] ?? '') ?>" placeholder="A1, B2, dll">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($barang['deskripsi'] ?? '') ?></textarea>
      </div>
      <div style="display:flex;gap:10px">
        <button type="submit" class="btn btn-accent">💾 Simpan</button>
        <a href="index.php" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>
<?php require_once '../../includes/footer.php'; ?>