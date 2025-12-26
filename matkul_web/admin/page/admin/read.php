<?php
$stmt = $pdo->query("SELECT * FROM admin");
?>
<a href="page/admin/create.php">Tambah Admin</a>
<h2>Daftar Admin</h2>
<table border="1">
    <tr><th>ID</th><th>Username</th><th>Nama</th><th>Aksi</th></tr>
    <?php while ($row = $stmt->fetch()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['username'] ?></td>
        <td><?= $row['nama_lengkap'] ?></td>
        <td>
            <a href="page/admin/update.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="page/admin/delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
