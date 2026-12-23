<?php
date_default_timezone_set('Asia/Jakarta');
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); cekRole(['superadmin','admin']);
$page_title = 'Log Aktivitas'; $breadcrumb = 'Sistem / Log Aktivitas'; $active_menu = 'log';
$logs = $pdo->query("
    SELECT l.*, u.username, u.nama_lengkap
    FROM log_aktivitas l
    LEFT JOIN users u ON l.user_id=u.id
    ORDER BY l.created_at DESC LIMIT 200
")->fetchAll();
require_once '../../includes/header.php';
?>
<div class="card">
  <div class="card-header">
    <div class="card-title">📝 Log Aktivitas Sistem</div>
    <span style="font-size:.8rem;color:var(--text-muted)">200 aktivitas terbaru</span>
  </div>
  <div class="card-body">
    <div class="search-bar" style="margin-bottom:16px">
      <div class="search-input" style="flex:1"><span class="icon">🔍</span>
        <input type="text" class="form-control" id="searchLog" placeholder="Cari aktivitas...">
      </div>
    </div>
    <div class="table-wrap">
      <table id="tblLog">
        <thead><tr><th>Waktu</th><th>User</th><th>Role</th><th>Aksi</th><th>Detail</th><th>IP</th></tr></thead>
        <tbody>
          <?php foreach($logs as $l): ?>
          <tr>
            <td style="white-space:nowrap"><?= date('d/m/Y H:i:s', strtotime($l['created_at'])) ?></td>
            <td><?= htmlspecialchars($l['username'] ?? 'Guest') ?></td>
            <td><span class="badge badge-info" style="font-size:.7rem"><?= htmlspecialchars($l['nama_lengkap'] ?? '—') ?></span></td>
            <td><span class="badge badge-teal"><?= htmlspecialchars($l['aksi']) ?></span></td>
            <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($l['detail'] ?? '—') ?></td>
            <td><code><?= htmlspecialchars($l['ip_address'] ?? '—') ?></code></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>liveSearch('searchLog','tblLog');</script>
<?php require_once '../../includes/footer.php'; ?>