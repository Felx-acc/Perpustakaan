<?php
require_once "../koneksi.php";
$sql = "SELECT d.id_denda, a.nama_anggota, d.tanggal, d.nominal
        FROM public.denda d
        JOIN public.anggota a ON d.id_anggota = a.id_anggota
        ORDER BY d.id_denda ASC";
$result = pg_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Denda</title></head>
<body>
    <h2>Data Denda</h2>
    <p><a href="../index.php">Beranda</a> | <a href="formdenda.php">+ Tambah Denda</a></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID Denda</th>
            <th>Anggota</th>
            <th>Tanggal</th>
            <th>Nominal</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars(trim($row['id_denda'])) ?></td>
            <td><?= htmlspecialchars($row['nama_anggota']) ?></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td>Rp <?= number_format((int)$row['nominal'], 0, ',', '.') ?></td>
            <td>
                <a href="editdenda.php?id=<?= urlencode(trim($row['id_denda'])) ?>">Edit</a> |
                <a href="hapusdenda.php?id=<?= urlencode(trim($row['id_denda'])) ?>" onclick="return confirm('Hapus denda ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
