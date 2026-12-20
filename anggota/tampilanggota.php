<?php
require_once "../koneksi.php";
$result = pg_query($conn, "SELECT id_anggota, nama_anggota, contact_anggota FROM public.anggota ORDER BY id_anggota ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Anggota</title></head>
<body>
    <h2>Data Anggota</h2>
    <p><a href="../index.php">Beranda</a> | <a href="formanggota.php">+ Tambah Anggota</a></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID Anggota</th>
            <th>Nama Anggota</th>
            <th>Kontak</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars(trim($row['id_anggota'])) ?></td>
            <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
            <td><?= htmlspecialchars($row['contact_anggota']) ?></td>
            <td>
                <a href="editanggota.php?id=<?= urlencode(trim($row['id_anggota'])) ?>">Edit</a> |
                <a href="hapusanggota.php?id=<?= urlencode(trim($row['id_anggota'])) ?>" onclick="return confirm('Hapus anggota ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
