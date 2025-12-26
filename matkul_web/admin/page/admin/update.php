<?php
require '../../../config/db.php';
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $stmt = $pdo->prepare("UPDATE admin SET nama_lengkap=? WHERE id=?");
    $stmt->execute([$nama, $id]);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE admin SET password=? WHERE id=?");
        $stmt->execute([$password, $id]);
    }

    header("Location: ../../../index.php?page=admin");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM admin WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch();
?>

<h2>Edit Admin</h2>
<form method="POST">
    Username: <strong><?= $data['username'] ?></strong><br>
    Nama Lengkap: <input type="text" name="nama" value="<?= $data['nama_lengkap'] ?>"><br>
    Password Baru (jika diubah): <input type="password" name="password"><br>
    <button type="submit">Update</button>
</form>
