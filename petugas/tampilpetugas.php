<?php
require_once "../koneksi.php";
$result = pg_query($conn, "SELECT id_petugas, nama_petugas, contact_petugas FROM public.petugas ORDER BY id_petugas ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Petugas</title></head>
<body>
    <h2>Data Petugas</h2>
    <p><a href="../index.php">Beranda</a> | <a href="formpetugas.php">+ Tambah Petugas</a></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID Petugas</th>
            <th>Nama Petugas</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars(trim($row['id_petugas'])) ?></td>
            <td><?= htmlspecialchars($row['nama_petugas']) ?></td>
            <td><?= htmlspecialchars($row['contact_petugas']) ?></td>
            <td>
                <a href="editpetugas.php?id=<?= urlencode(trim($row['id_petugas'])) ?>">Edit</a> |
                <a href="hapuspetugas.php?id=<?= urlencode(trim($row['id_petugas'])) ?>" onclick="return confirm('Hapus petugas ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
