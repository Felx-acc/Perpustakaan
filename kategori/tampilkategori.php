<?php
require_once "../koneksi.php";
$result = pg_query($conn, "SELECT id_kategori, kategori_buku FROM public.kategoribuku ORDER BY id_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Kategori Buku</title></head>
<body>
    <h2>Data Kategori Buku</h2>
    <p><a href="../index.php">Beranda</a> | <a href="formkategori.php">+ Tambah Kategori</a></p>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID Kategori</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = pg_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars(trim($row['id_kategori'])) ?></td>
            <td><?= htmlspecialchars($row['kategori_buku']) ?></td>
            <td>
                <a href="editkategori.php?id=<?= urlencode(trim($row['id_kategori'])) ?>">Edit</a> |
                <a href="hapuskategori.php?id=<?= urlencode(trim($row['id_kategori'])) ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
