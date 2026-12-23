<?php
require_once 'config/database.php';
session_start();


if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $captcha  = $_POST['captcha'] ?? '';
    $captcha_sess = $_SESSION['captcha'] ?? '';

    if (strtolower($captcha) !== strtolower($captcha_sess)) {
        $error = 'Kode captcha salah!';
    } elseif (empty($username) || empty($password)) {
        $error = 'Username dan password wajib diisi!';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND status = 'aktif'");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama']     = $user['nama_lengkap'];
            $_SESSION['role']     = $user['role'];
            $_SESSION['foto']     = $user['foto_profil'] ?: 'assets/img/default-avatar.png';

            logAktivitas($pdo, $user['id'], 'Login', 'User berhasil login');
            catatPengunjung($pdo, 'login.php');

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
            logAktivitas($pdo, null, 'Login Gagal', "Username: $username");
        }
    }
}


$captcha_text = strtoupper(substr(md5(rand()), 0, 5));
$_SESSION['captcha'] = $captcha_text;


catatPengunjung($pdo, 'login.php');


$total_pengunjung = $pdo->query("SELECT COUNT(*) as total FROM pengunjung")->fetch()['total'];
$stmt = $pdo->prepare("SELECT COUNT(*) as hari_ini FROM pengunjung WHERE tanggal = ?");
$stmt->execute([date('Y-m-d')]);
$pengunjung_hari_ini = $stmt->fetch()['hari_ini'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — SIMGP</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .captcha-box {
      background: var(--primary-dark);
      color: var(--accent);
      font-family: 'Poppins', monospace;
      font-size: 1.4rem;
      font-weight: 800;
      letter-spacing: 8px;
      padding: 10px 20px;
      border-radius: var(--radius-sm);
      text-align: center;
      user-select: none;
      text-decoration: none;
    }
    .alert-error {
      background: rgba(239,68,68,.15);
      border: 1px solid rgba(239,68,68,.3);
      color: #fca5a5;
      padding: 12px 16px;
      border-radius: var(--radius-sm);
      font-size: .88rem;
      margin-bottom: 18px;
    }
    
    .logo-box {
      font-size: 1rem !important;
      letter-spacing: 1px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 4px !important;
      font-weight: 800 !important;
    }
    .brand-kelompok {
      display: block;
      font-size: .72rem;
      color: rgba(255,255,255,.55);
      letter-spacing: 1px;
      margin-top: 6px;
      font-weight: 500;
    }
  </style>
</head>
<body class="login-page">
  <div class="login-container">

    <div class="login-brand">
      <div class="logo-box">📦 SIMGP</div>
      <h1>Sistem Informasi Manajemen</h1>
      <p>Gudang &amp; Pegawai Terintegrasi</p>
      <span class="brand-kelompok">Dibuat Oleh Kelompok 2</span>
    </div>

    <div class="login-card">
      <?php if ($error): ?>
        <div class="alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control"
                 placeholder="Masukkan username" required
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control"
                 placeholder="Masukkan password" required>
        </div>
        <div class="form-group">
          <label class="form-label">Kode Captcha</label>
          <div class="captcha-box mb-2"><?= $captcha_text ?></div>
          <input type="text" name="captcha" class="form-control"
                 placeholder="Ketik kode di atas" required maxlength="5"
                 style="margin-top:8px;text-transform:uppercase">
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%;justify-content:center;padding:13px;">
          Masuk ke Sistem
        </button>
      </form>

      <div class="login-stats" style="margin-top:24px">
        <div class="login-stat-item">
          <div class="num"><?= number_format($total_pengunjung) ?></div>
          <div class="label">Total Pengunjung</div>
        </div>
        <div class="login-stat-item">
          <div class="num"><?= number_format($pengunjung_hari_ini) ?></div>
          <div class="label">Pengunjung Hari Ini</div>
        </div>
      </div>
    </div>

    <p style="text-align:center;color:rgba(255,255,255,.4);font-size:.75rem;margin-top:20px">
      &copy; 2026 <strong>Kelompok 2</strong> &mdash; Sistem Informasi Manajemen Gudang &amp; Pegawai (SIMGP)
    </p>
  </div>
</body>
</html>
