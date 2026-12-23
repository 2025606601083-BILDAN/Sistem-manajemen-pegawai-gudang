<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); cekRole(['superadmin']);
if ($_GET['download'] ?? '' === '1') {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    $sql_output = "-- ============================================\n";
    $sql_output .= "-- Backup Database: " . DB_NAME . "\n";
    $sql_output .= "-- Tanggal: " . date('Y-m-d H:i:s') . "\n";
    $sql_output .= "-- ============================================\n\n";
    $sql_output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
    foreach ($tables as $table) {
        $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch();
        $sql_output .= "DROP TABLE IF EXISTS `$table`;\n";
        $sql_output .= $create['Create Table'] . ";\n\n";
        $rows = $pdo->query("SELECT * FROM `$table`")->fetchAll();
        if ($rows) {
            $cols = array_keys($rows[0]);
            $sql_output .= "INSERT INTO `$table` (`" . implode('`,`', $cols) . "`) VALUES\n";
            $vals = [];
            foreach ($rows as $row) {
                $escaped = array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote($v), $row);
                $vals[] = '(' . implode(',', $escaped) . ')';
            }
            $sql_output .= implode(",\n", $vals) . ";\n\n";
        }
    }
    $sql_output .= "SET FOREIGN_KEY_CHECKS=1;\n";

    logAktivitas($pdo, $_SESSION['user_id'], 'Backup Database', 'Download backup SQL');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="backup_' . DB_NAME . '_' . date('Ymd_His') . '.sql"');
    echo $sql_output;
    exit;
}
$page_title = 'Backup Database'; $breadcrumb = 'Sistem / Backup'; $active_menu = 'backup';
require_once '../../includes/header.php';
?>
<div class="card" style="max-width:550px">
  <div class="card-header"><div class="card-title">💾 Backup Database</div></div>
  <div class="card-body" style="text-align:center;padding:40px">
    <div style="font-size:4rem;margin-bottom:16px">💾</div>
    <h3 style="margin-bottom:8px">Backup Database Sistem</h3>
    <p style="color:var(--text-muted);margin-bottom:28px">Download seluruh data sistem dalam format SQL.<br>Simpan file ini di tempat yang aman.</p>
    <a href="?download=1" class="btn btn-accent" style="padding:14px 32px">
      ⬇️ Download Backup SQL
    </a>
    <p style="margin-top:20px;font-size:.78rem;color:var(--text-muted)">Database: <strong><?= DB_NAME ?></strong> | Waktu: <?= date('d/m/Y H:i') ?></p>
  </div>
</div>
<?php require_once '../../includes/footer.php'; ?>