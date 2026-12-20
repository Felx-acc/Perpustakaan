<?php
require_once "../koneksi.php";
$id = trim($_GET['id'] ?? '');
$res = pg_query_params($conn, "SELECT * FROM public.buku WHERE id_buku = $1", [$id]);
$row = pg_fetch_assoc($res);
if (!$row) {
    die("Buku tidak ditemukan.");
}
$kategori = pg_query($conn, "SELECT id_kategori, kategori_buku FROM public.kategoribuku ORDER BY id_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Edit Buku</title></head>
<body>
    <h2>Edit Buku</h2>
    <form action="editbuku2.php" method="post">
        <input type="hidden" name="id_buku" value="<?= htmlspecialchars(trim($row['id_buku'])) ?>">
        <p>ID Buku: <b><?= htmlspecialchars(trim($row['id_buku'])) ?></b></p>
        <p>Judul: <br><input type="text" name="judul" required maxlength="100" value="<?= htmlspecialchars($row['judul']) ?>"></p>
        <p>Kategori: <br>
            <select name="id_kategori" required>
                <?php while ($k = pg_fetch_assoc($kategori)): ?>
                    <option value="<?= htmlspecialchars(trim($k['id_kategori'])) ?>" <?= trim($k['id_kategori']) === trim($row['id_kategori']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['kategori_buku']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Tahun Terbit: <br><input type="number" name="tahun_terbit" min="1000" max="2100" value="<?= htmlspecialchars($row['tahun_terbit']) ?>"></p>
        <p>Stok: <br><input type="number" name="stok" required min="0" value="<?= htmlspecialchars($row['stok']) ?>"></p>
        <p><button type="submit">Update</button> <a href="tampilbuku.php">Batal</a></p>
    </form>
</body>
</html>
