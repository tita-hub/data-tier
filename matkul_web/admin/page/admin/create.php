<?php
require '../../../config/db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama = $_POST['nama'];

    $stmt = $pdo->prepare("INSERT INTO admin (username, password, nama_lengkap) VALUES (?, ?, ?)");
    $stmt->execute([$username, $password, $nama]);
    header("Location: ../../../index.php?page=admin");
}
?>

<h2>Tambah Admin</h2>
<form method="POST">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    Nama Lengkap: <input type="text" name="nama"><br>
    <button type="submit">Simpan</button>
</form>
