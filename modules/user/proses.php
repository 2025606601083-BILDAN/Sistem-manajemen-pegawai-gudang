<?php
require_once '../../config/database.php';
require_once '../../config/session.php';
cekLogin(); cekRole(['superadmin']);
$aksi = $_POST['aksi'] ?? '';
if ($aksi === 'tambah') {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username,password,nama_lengkap,email,role,status) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$_POST['username'],$hash,$_POST['nama_lengkap'],$_POST['email'],$_POST['role'],$_POST['status']]);
    logAktivitas($pdo,$_SESSION['user_id'],'Tambah User',$_POST['username']);
    header('Location: index.php?success=User+berhasil+ditambahkan'); exit;
}
if ($aksi === 'edit') {
    $stmt = $pdo->prepare("UPDATE users SET username=?,nama_lengkap=?,email=?,role=?,status=? WHERE id=?");
    $stmt->execute([$_POST['username'],$_POST['nama_lengkap'],$_POST['email'],$_POST['role'],$_POST['status'],$_POST['id']]);
    logAktivitas($pdo,$_SESSION['user_id'],'Edit User',$_POST['username']);
    header('Location: index.php?success=User+berhasil+diperbarui'); exit;
}
if ($aksi === 'reset_pass') {
    $hash = password_hash($_POST['password_baru'], PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash,$_POST['id']]);
    logAktivitas($pdo,$_SESSION['user_id'],'Reset Password',"User ID: ".$_POST['id']);
    header('Location: index.php?success=Password+berhasil+direset'); exit;
}
header('Location: index.php'); exit;