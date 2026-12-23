<?php
$_user_id   = $_SESSION['user_id']  ?? 0;
$_user_nama = $_SESSION['nama']     ?? 'User';
$_user_role = $_SESSION['role']     ?? 'pegawai';
$_user_foto = $_SESSION['foto']     ?? '';
$_words   = explode(' ', $_user_nama);
$_inisial = strtoupper(substr($_words[0] ?? 'U', 0, 1));
if (isset($_words[1])) $_inisial .= strtoupper(substr($_words[1], 0, 1));
catatPengunjung($pdo, basename($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($page_title ?? 'Dashboard') ?> — SIMGP KELOMPOK2</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
  <?php if (isset($extra_css)) echo $extra_css; ?>
</head>
<body>
<div id="toast-container"></div>
<div class="app-wrapper">
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
<nav id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo">SGP</div>
    <div class="brand-text">
      <h2>SIMGP</h2>
      <span>KELOMPOK2</span>
    </div>
    <button class="sidebar-close-btn" id="closeSidebarBtn" onclick="closeSidebar()" title="Tutup sidebar">&times;</button>
  </div>
  <div class="sidebar-user">
    <?php if (!empty($_user_foto) && file_exists(rtrim($_SERVER['DOCUMENT_ROOT'],'/') . '/' . ltrim(parse_url(BASE_URL, PHP_URL_PATH),'/') . $_user_foto)): ?>
      <img src="<?= BASE_URL . htmlspecialchars($_user_foto) ?>" alt="Foto"
           style="width:38px;height:38px;border-radius:50%;object-fit:cover;border:2px solid var(--accent)">
    <?php else: ?>
      <div style="width:38px;height:38px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:800;color:white;font-size:.9rem;flex-shrink:0">
        <?= $_inisial ?>
      </div>
    <?php endif; ?>
    <div class="user-info">
      <div class="name"><?= htmlspecialchars($_user_nama) ?></div>
      <span class="role-badge"><?= ucfirst($_user_role) ?></span>
    </div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-group-title">Menu Utama</div>
    <a href="<?= BASE_URL ?>dashboard.php"
       class="nav-item <?= ($active_menu??'')==='dashboard'?'active':'' ?>">
      <span class="nav-icon">📊</span> Dashboard
    </a>
    <div class="nav-group-title">Gudang</div>
    <a href="<?= BASE_URL ?>modules/barang/index.php"
       class="nav-item <?= ($active_menu??'')==='barang'?'active':'' ?>">
      <span class="nav-icon">📦</span> Data Barang
    </a>
    <a href="<?= BASE_URL ?>modules/transaksi/index.php"
       class="nav-item <?= ($active_menu??'')==='transaksi'?'active':'' ?>">
      <span class="nav-icon">🔄</span> Transaksi
    </a>
    <div class="nav-group-title">SDM</div>
    <a href="<?= BASE_URL ?>modules/pegawai/index.php"
       class="nav-item <?= ($active_menu??'')==='pegawai'?'active':'' ?>">
      <span class="nav-icon">👥</span> Data Pegawai
    </a>
    <a href="<?= BASE_URL ?>modules/absensi/index.php"
       class="nav-item <?= ($active_menu??'')==='absensi'?'active':'' ?>">
      <span class="nav-icon">✅</span> Absensi
    </a>
    <div class="nav-group-title">Laporan</div>
    <a href="<?= BASE_URL ?>modules/laporan/index.php"
       class="nav-item <?= ($active_menu??'')==='laporan'?'active':'' ?>">
      <span class="nav-icon">📋</span> Laporan
    </a>
    <?php if(in_array($_user_role, ['superadmin','admin'])): ?>
    <div class="nav-group-title">Sistem</div>
    <?php if($_user_role === 'superadmin'): ?>
    <a href="<?= BASE_URL ?>modules/user/index.php"
       class="nav-item <?= ($active_menu??'')==='user'?'active':'' ?>">
      <span class="nav-icon">🔑</span> Manajemen User
    </a>
    <a href="<?= BASE_URL ?>modules/user/backup.php" class="nav-item <?= ($active_menu??'')==='backup'?'active':'' ?>">
      <span class="nav-icon">💾</span> Backup Database
    </a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>modules/user/log.php"
       class="nav-item <?= ($active_menu??'')==='log'?'active':'' ?>">
      <span class="nav-icon">📝</span> Log Aktivitas
    </a>
    <?php endif; ?>
    <div class="nav-group-title">Akun</div>
    <a href="<?= BASE_URL ?>modules/profil/index.php"
       class="nav-item <?= ($active_menu??'')==='profil'?'active':'' ?>">
      <span class="nav-icon">👤</span> Profil Saya
    </a>
    <a href="<?= BASE_URL ?>logout.php" class="nav-item">
      <span class="nav-icon">🚪</span> Keluar
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="dark-toggle" onclick="toggleDarkMode()" style="cursor:pointer">
      <span>🌙 Dark Mode</span>
      <div class="toggle-switch" id="darkToggle"></div>
    </div>
  </div>
</nav>
<div class="main-content">
  <header class="app-header">
    <div class="header-left">
      <button class="btn-toggle-sidebar" onclick="toggleSidebar()">☰</button>
      <div class="page-title">
        <h1><?= htmlspecialchars($page_title ?? 'Dashboard') ?></h1>
        <div class="breadcrumb"><?= htmlspecialchars($breadcrumb ?? 'Beranda') ?></div>
      </div>
    </div>
    <div class="header-right">
      <button class="btn-notif" onclick="toggleNotifPanel()" title="Notifikasi">
        🔔
        <span class="notif-badge" id="notif-dot" style="display:none"></span>
      </button>
      <a href="<?= BASE_URL ?>modules/profil/index.php"
         style="display:flex;align-items:center;gap:8px;text-decoration:none">
        <?php if (!empty($_user_foto)): ?>
          <img src="<?= BASE_URL . htmlspecialchars($_user_foto) ?>"
               style="width:34px;height:34px;border-radius:50%;object-fit:cover;border:2px solid var(--accent)">
        <?php else: ?>
          <div style="width:34px;height:34px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;font-weight:800;color:white;font-size:.75rem">
            <?= $_inisial ?>
          </div>
        <?php endif; ?>
        <span style="font-size:.85rem;font-weight:600;color:var(--text);max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
          <?= htmlspecialchars($_user_nama) ?>
        </span>
      </a>
    </div>
  </header>
  <div class="page-content">