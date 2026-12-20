<?php
require_once "../koneksi.php";
$kategori = pg_query($conn, "SELECT id_kategori, kategori_buku FROM public.kategoribuku ORDER BY id_kategori ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Buku</title></head>
<body>
    <h2>Tambah Buku</h2>
    <form action="simpanbuku.php" method="post">
        <p>ID Buku (format B001): <br><input type="text" name="id_buku" required pattern="B[0-9]{3}"></p>
        <p>Judul: <br><input type="text" name="judul" required maxlength="100"></p>
        <p>Kategori: <br>
            <select name="id_kategori" required>
                <?php while ($k = pg_fetch_assoc($kategori)): ?>
                    <option value="<?= htmlspecialchars(trim($k['id_kategori'])) ?>"><?= htmlspecialchars($k['kategori_buku']) ?></option>
                <?php endwhile; ?>
            </select>
        </p>
        <p>Tahun Terbit: <br><input type="number" name="tahun_terbit" min="1000" max="2100"></p>
        <p>Stok: <br><input type="number" name="stok" required min="0"></p>
        <p><button type="submit">Simpan</button> <a href="tampilbuku.php">Batal</a></p>
    </form>
</body>
</html>
